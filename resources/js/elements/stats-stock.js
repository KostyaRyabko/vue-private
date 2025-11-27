import nunjucks from 'nunjucks';
import { GoogleCharts } from 'google-charts';
import { dateFormat } from '../helpers';
import moment from "moment";

const select = (e) => document.querySelector(e);
const selectById = (e) => document.getElementById(e);
let filterKey = 'day';

nunjucks.configure({ autoescape: true });

const stockIncomeRouteInput = document.querySelector('[data-stock-income-route]');

const getColor = (key) => {
  const colors = {
    more: '#a0ba2c',
    less: '#e11212',
  };

  return colors[key] ?? '#212121';
};

const requests = [false, false, false, false, false, false]

const disabeIntervalButtons = () => {
  const statistic_tabs = document.querySelector('.statistic-tabs')
  statistic_tabs.classList.add('disabledbutton')

  for(let i = 0; i < requests.length; ++i) {
    requests[i] = false
  }
}

const enableIntervalButtons = (pointer) => {
  requests[pointer] = true

  let flag = true
  requests.forEach(item => {
    if (item === false) {
      flag = false
    }
  })

  if (flag) {
    const statistic_tabs = document.querySelector('.statistic-tabs')

    statistic_tabs?.classList.remove('disabledbutton')
  }
}

if (stockIncomeRouteInput) {
  const stockIncomeRoute = stockIncomeRouteInput.value;
  const stockPackedRoute = document.querySelector('[data-stock-packed-route]').value;
  const stockCreatedOrdersRoute = document.querySelector('[data-stock-created-orders-route]').value;
  const stockDeliveredRoute = document.querySelector('[data-stock-delivered-orders-route]').value;
  const stockOrdersChartRoute = document.querySelector('[data-stock-orders-chart-route]').value;
  const stockDeliveriesChartRoute = document.querySelector('[data-stock-deliveries-chart-route]').value;
  const shippingGroupColorMap = document.getElementById('shippingGroupColorMapScript')
    ? JSON.parse(document.getElementById('shippingGroupColorMapScript').textContent)
    : {};

  const incomeBlock = selectById('income_block');

  // State
  const state = {
    income: [],
    packed: [],
    createdOrders: [],
    deliveredOrders: [],
    ordersChart: [],
    deliveriesChart: [],
  };

  const getIncome = () => {
    $.get(stockIncomeRoute + '?interval=' + $('input[name=interval]:checked').val()).done(function (
      response,
    ) {
      state.income = response;
      // FILL INCOME START -----------

      const income_box = selectById('income_box');

      let hyraImromeTitle = ''
      switch (filterKey) {
        case "day":
          hyraImromeTitle = income_box.dataset.hyraIncomeDay
          break;
        case "week":
          hyraImromeTitle = income_box.dataset.hyraIncomeWeek
          break;
        case "month":
          hyraImromeTitle = income_box.dataset.hyraIncomeMonth
          break;
      }

      const incomeLocales =
        [
          income_box.dataset.revenue,
          hyraImromeTitle,
          document.querySelector('[data-material-income]').dataset.materialIncome,
          income_box.dataset.rentedUnits,
          document.querySelector('[data-pc]').dataset.pc,
          income_box.dataset.today,
          income_box.dataset['week-2'],
          income_box.dataset.month
        ]

      setLoadingFalse(income_box);

      income_box.insertAdjacentHTML('afterbegin', handleIncomeHtml(response, incomeLocales));

      const income_half_hyra = selectById('income_half_hyra');
      const income_half_material = selectById('income_half_material');

      drawHalfDonutChart({}, income_half_hyra);
      drawHalfDonutChart({}, income_half_material);
      // FILL INCOME END -----------

      // GOOGLE CHARTS START -----------

      // uncomment to apply chart changes
      GoogleCharts.load(drawIncomeChart);

      function drawIncomeChart() {
        try {
          const data = GoogleCharts.api.visualization.arrayToDataTable([
            ['Chart thing', 'Chart amount'],
            ['7%', 100],
          ]);

          const chartOptions = {
            pieHole: 0.8,
            legend: 'none',
            slices: {
              0: { color: '#208BC8' },
            },
          };

          const pie_1_chart = new GoogleCharts.api.visualization.PieChart(selectById('income_chart'));
          pie_1_chart.draw(data, chartOptions);
        } catch (error) {
          // console.log(error);
        }
      }

      enableIntervalButtons(0)
      // GOOGLE CHARTS END -----------
    });
  };

  const getPacked = () => {
    $.get(stockPackedRoute + '?interval=' + $('input[name=interval]:checked').val()).done(function (
      response,
    ) {
      state.packed = response;
      const packedBox = selectById('packed_box');

      const packedLocales =
        [
          packedBox.dataset.packed,
          packedBox.dataset.packedEarlier,
          document.querySelector('[data-hyra]').dataset.hyra,
          document.querySelector('[data-material]').dataset.material,
          packedBox.dataset.today,
          packedBox.dataset['week-2'],
          packedBox.dataset.month
        ]

      setLoadingFalse(packedBox);

      packedBox.insertAdjacentHTML('afterbegin', htmlPackedBlock(response, packedLocales));
      enableIntervalButtons(1)
    });
  };

  const getCreatedOrders = () => {
    $.get(stockCreatedOrdersRoute + '?interval=' + $('input[name=interval]:checked').val()).done(
      function (response) {
        state.createdOrders = response;
        const ordered_box = selectById('ordered_box');
        setLoadingFalse(ordered_box);

        const orderedLocales = [
          ordered_box.dataset.orders,
          document.querySelector('[data-hyra]').dataset.hyra,
          document.querySelector('[data-material]').dataset.material,
          document.querySelector('[data-incomplete-orders]').dataset.incompleteOrders,
          ordered_box.dataset.orderByAdmin,
          ordered_box.dataset.orderByClient
        ]

        ordered_box.insertAdjacentHTML('afterbegin', htmlOrderedBlock(response, orderedLocales));
        enableIntervalButtons(2)
      },
    );
  };

  const getDelivered = () => {
    $.get(stockDeliveredRoute + '?interval=' + $('input[name=interval]:checked').val()).done(
      function (response) {
        state.deliveredOrders = response;

        const deliveredBox = selectById('delivered_box');
        const deliveredLocales =
          [
            deliveredBox.dataset.deliveries,
            deliveredBox.dataset.return,
            deliveredBox.dataset.cleaned,
            document.querySelector('[data-hyra]').dataset.hyra,
            document.querySelector('[data-material]').dataset.material,
            deliveredBox.dataset.min,
            deliveredBox.dataset.hyraReturn,
            deliveredBox.dataset.today,
            deliveredBox.dataset['week-2'],
            deliveredBox.dataset.month
          ]

        setLoadingFalse(deliveredBox);

        deliveredBox.insertAdjacentHTML('afterbegin', htmlDeliveredBlock(response, deliveredLocales));
        enableIntervalButtons(3)
      },
    );
  };

  const getOrdersChart = () => {
    $.get(stockOrdersChartRoute + '?interval=' + $('input[name=interval]:checked').val()).done(
      function (response) {
        state.ordersChart = response;

        createOrdersChart(response);
        // id => orders_table
        enableIntervalButtons(4)
      },
    );
  };

  const getDeliveriesChart = () => {
    $.get(stockDeliveriesChartRoute + '?interval=' + $('input[name=interval]:checked').val()).done(
      function (response) {
        state.deliveriesChart = response;

        // createExpressChart(response);
        createDeliveryAndReturnChart(response, shippingGroupColorMap);
        enableIntervalButtons(5)
      },
    );
  };

  const updateData = () => {
    const deliveredBox = selectById('delivered_box');
    const orderedBox = selectById('ordered_box');
    const packedBox = selectById('packed_box');
    const income_box = selectById('income_box');
    const orderedHtml = select('.ordered-row');
    const deliveredHtml = select('.delivered-row');

    clearMarkup(deliveredBox);
    clearMarkup(orderedBox);
    clearMarkup(packedBox);
    clearMarkup(income_box);
    clearMarkup(orderedHtml, false);
    clearMarkup(deliveredHtml, false);

    getIncome();
    getPacked();
    getCreatedOrders();
    getDelivered();
    getOrdersChart();
    getDeliveriesChart();
  };

  var inputFromLiveStatistics = document.getElementById('inputFromLiveStatistics')

  if (!inputFromLiveStatistics) {
      updateData();
  }


  const changeTitles = () => {
    const DaRTitle =  document.getElementById('DaR-title')
    const expressBox = document.getElementById('express_box')
    const expressTitle = expressBox.querySelector('h2.statistic-box-title')

    let titleText = `${DaRTitle.dataset.mainPart} ${(filterKey === 'month') ? DaRTitle.dataset.month : DaRTitle.dataset.week}`
    let expressTitleText = ''
    if (filterKey === 'month') {
      titleText = `${DaRTitle.dataset.mainPart} ${DaRTitle.dataset.month}`
      expressTitleText = `${expressBox.dataset.title} ${DaRTitle.dataset.month}`
    } else {
      titleText = `${DaRTitle.dataset.mainPart} ${DaRTitle.dataset.week}`
      expressTitleText = `${expressBox.dataset.title} ${DaRTitle.dataset.week}`
    }
    expressTitle.innerHTML = expressTitleText
    DaRTitle.innerHTML = titleText
  }

  $('input[name=interval]').on('click', function (e) {
    const value = e.target.value;
    filterKey = value;
    // changeTitles()
    updateData();
    disabeIntervalButtons()
  });
}

// CHART FUNCTIONS START -----------------

const formatNumber = (number) => new Intl.NumberFormat('sv', { currency: 'SEK' }).format(Number(number));


function drawHalfDonutChart(data, parent) {
  try {
    // data
    const _data = new GoogleCharts.api.visualization.arrayToDataTable([
      ['Chart thing', 'Chart amount'],
      ['Lorem ipsum', 50],
      ['Dolor sit', 50],
    ]);

    const chartOptions = {
      pieHole: 0.8,
      legend: 'none',
      pieSliceText: 'none',
      chartArea: { left: 0, top: 0, width: '96px', height: '96px' },
      pieStartAngle: 90,
      slices: {
        0: { color: 'transparent' },
        1: { color: '#208BC8' },
      },
      theme: 'maximized',
    };

    const pie_1_chart = new GoogleCharts.api.visualization.PieChart(parent);
    pie_1_chart.draw(_data, chartOptions);
  } catch (error) {
      // console.log(error);
  }
}

const dataTransfer = (to, from) => {
  to.created.count += from.created.count
  to.created.price += from.created.price

  to.delivered.count += from.delivered.count
  to.delivered.price += from.delivered.price
}

const fromWeekendOnMonday = (arr) => {
  for(let i = 0; i < 2; ++i) {
    dataTransfer(arr[2][1], arr[i][1])
  }
  arr.splice(0, 2)
}

function createOrdersChart(response) {
  const orders_chart = selectById('orders_chart');
  const orderedHtml = select('.ordered-row');
  const deliveredHtml = select('.delivered-row');

  GoogleCharts.load(drawCreateOrdersChart);

  let tableOrdered = [];
  let tableDelivered = [];

  function drawCreateOrdersChart() {
    const entries = Object.entries(response);
    const countOfDays = entries.length

    let dataAsWeeks = null
    if (filterKey === 'month') {
      dataAsWeeks = weeksDateFormat(entries)
    } else {
      fromWeekendOnMonday(entries)
    }

    const _columnsData =
      filterKey !== 'month'
        ? entries.map((chartData) => {
            const key = chartData[0];
            const values = chartData[1];

            const _count = Object.values(values).map((val) => Math.floor(val.count));

            tableOrdered.push(Math.floor(values.created.price));
            tableDelivered.push(Math.floor(values.delivered.price));

            return [dateFormat(orders_chart, key, countOfDays), ..._count];
          })
        : dataAsWeeks.map((dataArr, i) => {
            const values = dataArr
              .map(([_, obj]) => Object.values(obj).map((val) => Math.floor(val.price)))
              .reduce((acc, prevState) => {
                const arr = [];

                arr[0] = acc[0] + prevState[0];
                arr[1] = acc[1] + prevState[1];

                return arr;
              });
              tableOrdered.push(Math.floor(values[0]));
              tableDelivered.push(Math.floor(values[1]));

            return [weekTitle(dataArr), ...values];
          });

    const chartOptions = {
      legend: 'none',
      colors: ['#f87f02', '#245571'],
      chartArea:{left: 40, top: 20, width: "100%",},
      hAxis:  (filterKey !== 'month') && (orders_chart.offsetWidth < (45 * countOfDays)) ? {direction: 1, slantedText: true, slantedTextAngle: 45} : {},
      vAxis: {format: 'short'}
    };

    orderedHtml.insertAdjacentHTML(
      'beforeEnd',
      `<div class="orders-table-cell orders-table-title is-ordered">${orderedHtml.dataset.tableOrdered}</div>`,
    );

    deliveredHtml.insertAdjacentHTML(
      'beforeEnd',
      `<div class="orders-table-cell orders-table-title is-delivered">${deliveredHtml.dataset.tableDelivered}</div>`,
    )

    tableOrdered.map((data) =>
      orderedHtml.insertAdjacentHTML(
        'beforeEnd',
        `<div class="orders-table-cell">${formatNumber(Math.trunc(data))}</div>`,
      ),
    );

    tableDelivered.map((data) =>
      deliveredHtml.insertAdjacentHTML(
        'beforeEnd',
        `<div class="orders-table-cell">${formatNumber(Math.trunc(data))}</div>`,
      ),
    );

    const _data = GoogleCharts.api.visualization.arrayToDataTable([
      ['date', 'Ordered', 'Delivered'],
      ..._columnsData,
    ]);
    const column_1_chart = new GoogleCharts.api.visualization.ColumnChart(orders_chart);
    column_1_chart.draw(_data, chartOptions);
  }
}

const countOfTotal = (data) => {
  const dataArr =  Object.values(data);
  const totalPrice = dataArr.reduce((acc, cur) => {

    cur = Object.values(cur)
    const sumOfChartDateItemDeliveries = cur.reduce((accum, current) => {
      return accum + current.price
    }, 0)

    return acc + sumOfChartDateItemDeliveries
  }, 0)

  const DaRTotalPrice = document.querySelector('#DaR-total-price')
  DaRTotalPrice.innerHTML = `${formatNumber(totalPrice)} kr`
}

const nextDayOfWeek = (curDate, day) => {
  let date = new Date(curDate),
    delta = day - date.getDay()
  delta = (delta >= 0) ? delta : 7 + delta
  return moment(curDate).add(delta, 'days').format('YYYY-MM-DD')
}

const countOfDaysBetweenDates = (date1, date2) => {
  let Date1 = new Date (date1);
  let Date2 = new Date (date2);
  let oneDay = 1000*60*60*24
  return  Math.ceil((Date2.getTime() - Date1.getTime())/oneDay);
}

const weeksDateFormat = (arr) => {
  let weeksDay = []
  const date = `${moment().format('YYYY')}-${arr[0][0]}`
  let countOfDays = countOfDaysBetweenDates(date, nextDayOfWeek(date, 5)) + 1
  weeksDay.push(arr.slice(0, countOfDays))

  while (countOfDays < arr.length) {
    if (countOfDays + 7 <= arr.length) {
      weeksDay.push(arr.slice(countOfDays, countOfDays + 7))
      countOfDays += 7
    } else {
      for (let i = 6; i > 0; --i) {
        if (countOfDays + i <= arr.length) {
          weeksDay.push(arr.slice(countOfDays, countOfDays + i))
          countOfDays += i
        }
      }
    }
  }

  return weeksDay
}

const arraySum = (arr) => {
  let sumOfArray = 0
  for (let i = 0; i < arr.length; i++) {
    sumOfArray += arr[i];
  }
  return sumOfArray
}

const isWeekend = (date) => ([0,6].indexOf(new Date(date).getDay()) != -1)

const weekTitle = (arr) => {
  const lang = $('html').attr('lang')
  moment.locale(lang)

  const firstDay = `${moment().format('YYYY')}-${arr[0][0]}`
  const monday = !isWeekend(firstDay) ?
    moment(firstDay, 'YYYY-MM-DD').format('D') :
    moment(nextDayOfWeek(firstDay, 1)).format('D')
  let lastDay = moment(arr[arr.length-1][0], 'MM-DD').format('LL')
  lastDay = lastDay.split(' ')
  lastDay = lang === 'en' ? `${lastDay[1]} ${lastDay[0]}`.replaceAll(',', '') : `${lastDay[0]} ${lastDay[1]}`
  const week = moment(`${moment().format('YYYY')}-${arr[arr.length-1][0]}`, 'YYYY-MM-DD').week()

  let weekLocale = null
  switch (lang) {
    case 'sv':
      weekLocale = 'Vecka'
      break
    case 'en':
      weekLocale = 'Week'
      break
    case 'pl':
      weekLocale = 'Tydzień'
      break
    case 'ru':
      weekLocale = 'Неделя'
      break
  }

  return `${weekLocale} ${week} \n${monday}-${lastDay}`
}


function createDeliveryAndReturnChart(response, shippingGroupColorMap) {
  const develivery_chart = selectById('develivery_chart');
  GoogleCharts.load(drawDeliveryAndReturnChart);

  const groupDeliveries = (deliveries, requestData, arrayOfDeliveries, isFree=false) => {
    const price = arrayOfDeliveries.reduce( (acc, cur) => {
      return acc + (isFree?0:(requestData[cur]?requestData[cur].price:0))
    }, 0)

    const count = arrayOfDeliveries.reduce( (acc, cur) => {
      return acc + (requestData[cur]?requestData[cur].count:0)
    }, 0)

    deliveries.price.push(price)
    deliveries.count.push(count)
  }

  const prepareDateForDeliveryAndReturnChart = (values) => {
    const deliveries = { price: [], count: [] };

    Object.keys(shippingGroupColorMap).forEach(function(groupKey) {
      groupDeliveries(deliveries, values, shippingGroupColorMap[groupKey].ids, groupKey === 'planning_shipping');
    });

    return deliveries;
  }

  function drawDeliveryAndReturnChart() {
    const { data } = response;
    countOfTotal(data)

    if (window.innerWidth <= 900) {
      develivery_chart.classList.remove('pr-3')
    }

    const entries = Object.entries(data);
    const countOfDays = entries.length

    let dataAsWeeks = null
    if (filterKey === 'month') {
      dataAsWeeks = weeksDateFormat(entries)
    }

    const pc = document.querySelector('.statistic-container-grid').dataset.pc

    const _columnsData =
      filterKey !== 'month'
        ? entries.map((chartData) => {
            const key = chartData[0];
            const values = chartData[1];
            const { count, price } = prepareDateForDeliveryAndReturnChart(values)

            let countOfDeliveriesPerDay = arraySum(count);
            let totalPriceOfDeliveriesPerDay = arraySum(price);

            let countPriceArray = [];
            Object.keys(shippingGroupColorMap).forEach(function(groupKey, key) {
              countPriceArray.push(count[key]);
              countPriceArray.push(`Count: ${count[key]} \n Price: ${price[key]} kr`);
            });

            return [`${dateFormat(develivery_chart, key, countOfDays)}\n${countOfDeliveriesPerDay} ${pc}\n${totalPriceOfDeliveriesPerDay} kr`,
              ...countPriceArray
              ];
          })
        : dataAsWeeks.map((dataArr) => {
            const emptyGroupsArray = Object.values(shippingGroupColorMap).map(g => 0); // [0, 0, 0, 0, ...., 0]
            const count = emptyGroupsArray,
              price = emptyGroupsArray;

            dataArr.forEach(day => {
              const { count: countByDay, price: priceByDay } = prepareDateForDeliveryAndReturnChart(day[1])
              for (let i = 0; i < count.length; i++) {
                count[i] += countByDay[i]
                price[i] += priceByDay[i]
              }
            })

            let countOfDeliveriesPerDay = arraySum(count);
            let totalPriceOfDeliveriesPerDay = arraySum(price);

            let countPriceArray = [];
            Object.keys(shippingGroupColorMap).forEach(function(groupKey, key) {
              countPriceArray.push(count[key]);
              countPriceArray.push(`Count: ${count[key]} \n Price: ${price[key]} kr`);
            });

            return [`${weekTitle(dataArr)}\n${countOfDeliveriesPerDay} ${pc}\n${totalPriceOfDeliveriesPerDay} kr`,
                ...countPriceArray
              ];
          });

      const chartOptions = {
        legend: 'none',
        colors: Object.values(shippingGroupColorMap).map(g => g.background),
        chartArea:{left: 40, top: 20, width: "100%",},
        hAxis:  (filterKey !== 'month') && (develivery_chart.offsetWidth < (45 * countOfDays)) ? {direction: 1, slantedText: true, slantedTextAngle: 45} : {}
      };

    let groupChartDataArray = ['date'];
    Object.keys(shippingGroupColorMap).forEach(function() { // For each group `'', {type: 'string', role: 'tooltip'},`
      groupChartDataArray.push('');
      groupChartDataArray.push({type: 'string', role: 'tooltip'});
    });

    const _data = GoogleCharts.api.visualization.arrayToDataTable([
      groupChartDataArray,
      ..._columnsData,
    ]);

    const column_1_chart = new GoogleCharts.api.visualization.ColumnChart(develivery_chart);
    column_1_chart.draw(_data, chartOptions);
  }
}

function createExpressChart(response) {
  const deliveres_chart = selectById('express_chart');
  GoogleCharts.load(drawExpressChart);

  function drawExpressChart() {
    const { pieDiagram } = response;

    const entries = Object.entries(pieDiagram);

    const chartOptions = {
      legend: 'none',
      slices: {
        0: { color: '#208BC8' },
        1: { color: '#4D4D4F' },
      },
      tooltip: {textStyle: {color: '#FF0000'}, showColorCode: true},
      pieSliceText: `label`,
      pieSliceTextStyle: {fontSize: 14},
      chartArea: { left: 0, top: 0, width: '100%', height: '100%' },
    };

    const deliveryLabel = document.getElementById('express_box_delivery')
    deliveryLabel.innerHTML = `${deliveryLabel.dataset.delivery} - ${formatNumber(Math.trunc(entries[0][1].price))} kr`

    const returnLabel = document.getElementById('express_box_return')
    returnLabel.innerHTML = `${returnLabel.dataset.return} - ${formatNumber(Math.trunc(entries[1][1].price))} kr`
    const unit = document.querySelector('[data-pc]').dataset.pc;
    const _pieDiagram = entries.map((value) => {
      // const key = `${value[1].count}pc. \n ${value[1].price} kr`;
      const key = `${value[1].count}`;
      const sum = Math.floor(value[1].price);
      return [key, sum === 0 ? 100 : sum];
    });

    const _data = GoogleCharts.api.visualization.arrayToDataTable([['_', '_'], ..._pieDiagram]);

    const pie_1_chart = new GoogleCharts.api.visualization.PieChart(deliveres_chart);
    pie_1_chart.draw(_data, chartOptions);
  }
}
// CHART FUNCTIONS END -----------------

// UTILS START -------------------------

function clearMarkup(e, withLoading = true) {
  e.innerHTML = '';

  withLoading && setLoadingTrue(e);
}

function setLoadingTrue(e) {
  e.classList.add('is-loading');
  e.classList.add('add');
}

function setLoadingFalse(e) {
  e.classList.remove('is-loading');
  e.classList.remove('add');
}

const calcPercentInRent = (a, b) => {
  var diff = b / a;
  return Math.floor(diff * 100);
};

function splitArrayIntoChunks(arr, len) {
  let chunks = [],
    i = 0,
    n = arr.length;

  while (i < n) chunks.push(arr.slice(i, (i += len)));

  return chunks;
}

function handleIncomeHtml(data, locales) {
  const { units, materialPrice, rentPrice } = data;

  const totalSumAll = (units.loan && units.tool ? units.loan.all + units.tool.all : 0);
  const totalSumOnRent = (units.loan && units.tool ? units.loan.onRent + units.tool.onRent : 0);
  const percentDiff = calcPercentInRent(totalSumAll, totalSumOnRent);

  let period = ''

  if (filterKey == 'day') {
    console.log(locales[5])
    period = locales[5]
  } else if (filterKey == 'week') {
    period = locales[6]
    // console.log(locales[6])
  } else if (filterKey == 'month') {
    console.log(locales[7])
    period = locales[7]
  }

  return `
  <h2 class='statistic-box-title'>${locales[0]}</h2>
  <div class="d-flex justify-content-between align-items-center">
    <h4 class="statistic-main-title m-0">${formatNumber(Math.trunc(materialPrice + rentPrice))} kr</h4>

    </div>
  </div>

  <hr class="divider">

<div class="d-flex flex-row justify-content-between">
<div class="d-flex justify-content-between align-items-start" style="position:relative;">
    <div class="">
      <div class="statistic-info-row-title" style="width: auto">${locales[1]}:</div> <span class="statistic-title">${formatNumber(
    Math.trunc(rentPrice),
  )} kr</span>
    </div>
  </div>
  <div class="d-flex justify-content-between align-items-start text-right" style="position:relative;">
    <div class="">
      <div class="statistic-info-row-title" style="width: auto">${locales[2]}:</div> <span class="statistic-title">${formatNumber(
    Math.trunc(materialPrice),
  )} kr</span>
    </div>
  </div>
</div>

  <hr class="divider">

  <div class="mt-2">
    <h2 class='statistic-box-title'>${locales[3]} ${period}</h2>
    <div class="stats-line-container m-0">
      <div class="d-flex justify-content-between align-items-end">
        <h3 class="statistic-main-title m-0">${formatNumber(Math.floor(totalSumOnRent))} ${locales[4]}</h3>
        <p class="statistic-blue-text m-0">${percentDiff}%</p>
      </div>
      <div class="stats-line r-8">
        <div class="stats-line-bg r-8" style="width: ${percentDiff}%;background:#208BC8"></div>
      </div>
    </div>
  </div>
  `;
}

function htmlOrderedBlock(data, locales) {
  const { amount, materialPrice, rentAmount, unclosedOrders } = data;
  const unit = document.querySelector('[data-pc]').dataset.pc;

  const orderedBlockHtml = `
  <h2 class='statistic-box-title'>${locales[0]}</h2>
  <div class="statistic-row d-flex">
    <div class="statistic-col flex-1">
      <h5 class="text-center m-0 statistic-main-title">${formatNumber(Math.trunc(amount))}</h5>
      <hr class='divider statistic-green-bg mt-0'></hr>
      <p class='statistic-green-text font-weight-bold text-center'></p>
    </div>

    <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
      <div class="stats-line r-8">
        <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
      </div>
      <div class="d-flex justify-content-between align-items-start mt-3">
        <div class="statistic-info-row d-flex flex-column">
          <div class="statistic-info-row-title hyra">${locales[1]}:</div> <span class="statistic-title">${formatNumber(Math.trunc(rentAmount))} ${unit}</span>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-start mt-2">
        <div class="statistic-info-row d-flex flex-column">
          <div class="statistic-info-row-title material">${locales[2]}:</div> <span class="statistic-title">${formatNumber(
            Math.trunc(materialPrice),
          )} kr</span>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-start mt-2">
        <div class="statistic-info-row d-flex flex-column">
          <div class="statistic-info-row-title material">${locales[4]}:</div>
          <span class="statistic-title">${data.umountOrders.admin} st</span>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-start mt-2">
        <div class="statistic-info-row d-flex flex-column">
          <div class="statistic-info-row-title material">${locales[5]}:</div>
          <span class="statistic-title">${data.umountOrders.client} st</span>
        </div>
      </div>

    </div>
  </div>`

  const incompleteOrders = `
  <div>
    <p classname="m-0 mt-2" style="color:#245571"> ${locales[3]}: <span classname="statistic-title">${unclosedOrders.amount} st</span></p>
  </div>`;

  return filterKey === 'day' ? orderedBlockHtml + incompleteOrders : orderedBlockHtml
}

function htmlPackedBlock(data, locales) {
  const { amount, materialPrice, packedEarlier, rentAmount } = data;
  const unit = document.querySelector('[data-pc]').dataset.pc;

  let periodName = ''

  if (filterKey == 'day') {
    periodName = locales[4]
  } else if (filterKey == 'week') {
    periodName = locales[5]
  } else if (filterKey == 'month') {
    periodName = locales[6]
  }

  const thisWeek = filterKey === 'week' ? `<p className="m-0 mt-2" style="color:#245571"> ${locales[1]}: <span
    className="statistic-title">${formatNumber(Math.trunc(packedEarlier))} ${unit}</span></p>` : ''

  return `
  <h2 class='statistic-box-title'>${locales[0]} ${periodName}</h2>
  <div class="statistic-row d-flex">
  <div class="statistic-col flex-1">
    <h5 class="text-center m-0 statistic-main-title">${formatNumber(Math.trunc(amount))}</h5>
    <hr class='divider statistic-red-bg mt-0'></hr>
    <p class='statistic-red-text text-center font-weight-bold'></p>
  </div>

  <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
    <div class="stats-line r-8">
      <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
    </div>
    <div class="d-flex flex-row justify-content-between">
    <div class="d-flex justify-content-between align-items-start mt-3">
      <div class="statistic-info-row d-flex flex-column">
        <div class="statistic-info-row-title">${locales[2]}:</div> <span class="statistic-title" data-hyra>${formatNumber(Math.trunc(rentAmount))} ${unit}</span>
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-start mt-3 text-right">
      <div class="statistic-info-row d-flex flex-column">
        <div class="statistic-info-row-title material">${locales[3]}:</div> <span class="statistic-title" data-material>${formatNumber(
    Math.trunc(materialPrice),
  )} kr</span>
      </div>
    </div>
    </div>
  </div>
  </div>
    ${thisWeek}
  `;
}

function htmlDeliveredBlock(data, locales) {
  const { amount, cleaned, materialPrice, rentAmount, amountOfWeek } = data;
  const unit = document.querySelector('[data-pc]').dataset.pc;

  let periodName = ''
  if (filterKey == 'day') {
    periodName = locales[7]
  } else if (filterKey == 'week') {
    periodName = locales[8]
  } else if (filterKey == 'month') {
    periodName = locales[9]
  }

  const byWeek = filterKey === 'week' ?
    `<div>
      <span class="statistic-info-row-title" style="font-size: 20px;"> Denna vecka: </span>
      <span class="statistic-title"> ${amountOfWeek} </span>
    </div>` :
    ''

  return `
  <div>
    <div class="d-flex justify-content-between flex-wrap">
      <h2 class='statistic-box-title mr-2'>${locales[0]} ${periodName}</h2>
      ${byWeek}
    </div>
    <div class="statistic-row d-flex">
      <div class="statistic-col flex-1">
        <h5 class="text-center m-0 statistic-main-title">${formatNumber(Math.trunc(amount))}</h5>
        <hr class='divider statistic-red-bg mt-0'></hr>
        <p class='statistic-red-text text-center font-weight-bold'></p>
      </div>

      <div id="delivered_col_info" class="statistic-col flex-2 ml-4" style="margin-top: 10px">
        <div class="stats-line r-8">
          <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
        </div>
        <div class="d-flex justify-content-between flex-row">
        <div class="d-flex justify-content-between align-items-start mt-3">
          <div class="statistic-info-row d-flex flex-column">
            <div class="statistic-info-row-title">${locales[3]}:</div> <span class="statistic-title">${formatNumber(Math.trunc(rentAmount))} ${unit}</span>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-start mt-3 text-right">
          <div class="statistic-info-row d-flex flex-column">
            <div class="statistic-info-row-title">${locales[4]}:</div> <span class="statistic-title">${formatNumber(
    Math.trunc(materialPrice),
  )} kr</span>
          </div>
        </div>
        </div>
      </div>
    </div>
  </div>



  <hr class="divider mt">

  <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
    <div class="">
      <div class="statistic-info-row-title" style="width: auto">${locales[1]}:</div> <span class="statistic-title">${formatNumber(
        Math.trunc(data.return.amount)
      )} ${unit}</span>
    </div>

    <div class="text-right">
      <div class="statistic-info-row-title">${locales[6]}:</div> <span class="statistic-title">${formatNumber(
        Math.trunc(data.return.rentAmount)
      )} ${unit}</span>
    </div>
  </div>

  <hr class="divider mt">

  <div>
    <div class="statistic-row">
      <h2 class='statistic-box-title'>${locales[2]}</h2>

      <div class="d-flex mt-3">
        <h5 class="text-center m-0 statistic-main-title">${formatNumber(Math.trunc(cleaned.amount))}</h5>

        <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
          <div class="stats-line r-8">
            <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
          </div>
          ${/*<p class="statistic-blue-text m-0 mt-3">${formatNumber(Math.trunc(cleaned.min))} ${locales[5]}</p>*/''}
          <p class="statistic-blue-text m-0 mt-3">${0} ${locales[5]}</p>
        </div>
      </div>
    </div>
  </div>
  `;
}

// UTILS END -------------------------
