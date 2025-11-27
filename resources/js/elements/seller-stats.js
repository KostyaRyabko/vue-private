import nunjucks from 'nunjucks';
import {GoogleCharts} from 'google-charts';
import {dateFormat, exists} from '../helpers';
import axios from 'axios';
import moment from 'moment';

const selectById = (e) => document.getElementById(e);

nunjucks.configure({autoescape: true});

let timeInterval = 'day'
let sizeOfInterval = 0

let filterKey = {
  material: true,
  hyra: true,
  delivered: true
};

const calculateTheAmount = () => {
  const price = calcItem('price')
  const TB = calcItem('tb')
  const col = calcItem('tg')
  calcItem('orders')
  calcItem('customers')
  calcItem('active-customers')

  try {
    const totalTG = price > 0 ? Math.round(TB / price * 100) + '%' : '0%'
    col[col.length - 2].innerHTML = totalTG
    col[col.length - 1].innerHTML = totalTG
  } catch (error) {
  }
}

const calcItem = (name) => {
  try {
    const col = Array.from(document.querySelectorAll(`div[data-${name}]`))
    const total = col.reduce((acc, item, index) => {
      if (index === 0) {
        return acc += 0
      }

      let number = name == 'price' ? item.firstChild.innerHTML + '' : item.innerHTML + ''

      number = number.split(',')
      number = number.join('.')

      const space = number.indexOf('&nbsp;')
      if (space) {
        number = number.split('')
        number = number.filter((character) => {
          return (!isNaN(character) && character != '' && character != ' ') || character == '.'
        })
        number = number.join('')
      }

      return acc += Number(number)
    }, 0)
    col[col.length - 2].innerHTML = name == 'tg' ? ' —' : formatNumber(total)
    col[col.length - 1].innerHTML = name == 'tg' ? ' —' : formatNumber(total)

    if (name == 'tb' && !filterKey.delivered) {
      col[col.length - 2].innerHTML = ' —'
      col[col.length - 1].innerHTML = ' —'
    }

    return name == 'tg' ? col : total
  } catch {/* обычно срабатывает при заргузке */
  }
}

const weekTitle = (week) => {
  const lang = $('html').attr('lang')
  moment.locale(lang)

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

  const sameMonth = moment(week[0]).format('MMMM') === moment(week[1]).format('MMMM')

  const firstDay = sameMonth ?
    moment(week[0]).format('D') :
    moment(week[0]).format('D MMMM')

  let lastDay = moment(week[1]).format('LL')
  lastDay = lastDay.replaceAll(',', '')
  lastDay = lastDay.split(' ')
  lastDay = lang === 'en' ? `${lastDay[1]} ${lastDay[0]}` : `${lastDay[0]} ${lastDay[1]}`
  lastDay = sameMonth ? lastDay : '\n' + lastDay

  week.shift()
  week.shift()

  week[0] = `${weekLocale} ${week[0].split(' ')[1]} \n${firstDay}-${lastDay}`
}

const totalOfDate = (date) => {
  let count = 0
  for (let i = 1; i < date.length; i++) {
    count += date[i];
  }
  return `\n${formatNumber(count)} kr`
}

const monthDiff = (dateFrom, dateTo) => {
  return dateTo.getMonth() - dateFrom.getMonth() +
    (12 * (dateTo.getFullYear() - dateFrom.getFullYear()))
}

// could provide true/false flag to remove formatNumber
const filterData = (data) => {
  if (filterKey.material && filterKey.hyra) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: filterKey.delivered === true ? formatNumber(value.price) : formatNumber(value.orders_material_price + value.orders_rent_price),
            tb: filterKey.delivered === true ? formatNumber(value.tb) : ' —',
            tg: filterKey.delivered === true ? `${value.tg}%` : ' —',
            // нужно сделать условие
            orders: filterKey.delivered === true ? value.deliveredOrders : value.orders,
          },
        ];
      });
      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: filterKey.delivered === true ? formatNumber(data.price) : formatNumber(data.orders_material_price + data.orders_rent_price),
        tb: filterKey.delivered === true ? formatNumber(data.tb) : ' —',
        tg: filterKey.delivered === true ? `${data.tg}%` : ' —',
        // нужно сделать условие
        orders: filterKey.delivered === true ? data.deliveredOrders : data.orders,
        days,
      };
    }

    return {
      ...data,
      price: filterKey.delivered === true ? formatNumber(data.price) : formatNumber(data.orders_material_price + data.orders_rent_price),
      tb: filterKey.delivered === true ? formatNumber(data.tb) : '&nbsp; &#8212;',
      tg: filterKey.delivered === true ? `${data.tg}%` : '&nbsp; &#8212;',
    };
  } else if (filterKey.hyra) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: filterKey.delivered === true ? formatNumber(value.toolPrice) : formatNumber(value.orders_rent_price),
            tb: filterKey.delivered === true ? formatNumber(Math.round(value.toolTB)) : ' —',
            tg: filterKey.delivered === true ? `${value.toolTG}%` : ' —',
            // нужно сделать условие
            orders: filterKey.delivered === true ? value.deliveredOrders : value.orders,
          },
        ];
      });

      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: filterKey.delivered === true ? formatNumber(data.toolPrice) : formatNumber(data.orders_rent_price),
        tb: filterKey.delivered === true ? formatNumber(data.toolTB) : ' —',
        tg: filterKey.delivered === true ? `${data.toolTG}%` : ' —',
        // нужно сделать условие
        orders: filterKey.delivered === true ? data.deliveredOrders : data.orders,
        days,
      };
    }

    return {
      ...data,
      price: filterKey.delivered === true ? formatNumber(data.toolPrice) : formatNumber(data.orders_rent_price),
      tb: filterKey.delivered === true ? formatNumber(data.toolTB) : ' —',
      tg: filterKey.delivered === true ? `${data.toolTG}%` : ' —',
    };
  } else if (filterKey.material) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: filterKey.delivered === true ? formatNumber(value.materialPrice) : formatNumber(value.orders_material_price),
            tb: filterKey.delivered === true ? formatNumber(value.materialTB) : ' —',
            tg: filterKey.delivered === true ? `${value.materialTG}%` : ' —',
            // нужно сделать условие
            orders: filterKey.delivered === true ? value.deliveredOrders : value.orders,
          },
        ];
      });

      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: filterKey.delivered === true ? formatNumber(data.materialPrice) : formatNumber(data.orders_material_price),
        tb: filterKey.delivered === true ? formatNumber(data.materialTB) : ' —',
        tg: filterKey.delivered === true ? `${data.materialTG}%` : ' —',
        // нужно сделать условие
        orders: filterKey.delivered === true ? data.deliveredOrders : data.orders,
        days,
      };
    }

    return {
      ...data,
      price: filterKey.delivered === true ? formatNumber(data.materialPrice) : formatNumber(value.orders_material_price),
      tb: filterKey.delivered === true ? formatNumber(data.materialTB) : ' —',
      tg: filterKey.delivered === true ? `${data.materialTG}%` : ' —',
    };
  }
};

const filterDataForChart = (data) => {
  console.log(data);
  if (filterKey.material && filterKey.hyra) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: value.materialPrice + value.toolPrice,
            tb: value.materialTB + value.toolTB,
            tg: value.materialTG + value.toolTG,
          },
        ];
      });

      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: data.materialPrice + data.toolPrice,
        tb: data.materialTB + data.toolTB,
        tg: data.materialTG + data.toolTG,
        days,
      };
    }

    return {
      ...data,
      price: data.materialPrice + data.toolPrice,
      tb: data.materialTB + data.toolTB,
      tg: data.materialTG + data.toolTG,
    };
  } else if (filterKey.hyra) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: value.toolPrice,
            tb: value.toolTB,
            tg: value.toolTG,
          },
        ];
      });

      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: data.toolPrice,
        tb: data.toolTB,
        tg: data.toolTG,
        days,
      };
    }

    return {
      ...data,
      price: data.toolPrice,
      tb: data.toolTB,
      tg: data.toolTG,
    };
  } else if (filterKey.material) {
    if (data.days) {
      const _days = Object.entries(data.days).map(([key, value]) => {
        return [
          key,
          {
            ...value,
            price: value.materialPrice,
            tb: value.materialTB,
            tg: value.materialTG,
          },
        ];
      });

      const days = Object.fromEntries(_days);

      return {
        ...data,
        price: data.materialPrice,
        tb: data.materialTB,
        tg: data.materialTG,
        days,
      };
    }

    return {
      ...data,
      price: data.materialPrice,
      tb: data.materialTB,
      tg: data.materialTG,
    };
  }
};

const sellersStatsRoute = document.querySelector('[data-sellers-stats-route]');
if (sellersStatsRoute) {
  const parentsOfTables = document.querySelectorAll('div[data-device]')
  const route = sellersStatsRoute.value;
  const tablesExample = document.querySelectorAll('.seller-stats-template');
  const template = [tablesExample[0].innerHTML, tablesExample[1].innerHTML]
  tablesExample.forEach(item => {
    item.remove();
  })

  const checkboxes = $('.statistic-check');
  checkboxes.push(document.getElementById('swich'))

  const changeIncomeTooltipDate = () => {
    if (!filterKey.delivered) {
      template[0] = template[0].replaceAll('row.materialPrice', 'row.orders_material_price')
      template[0] = template[0].replaceAll('row.toolPrice', 'row.orders_rent_price')
    } else {
      template[0] = template[0].replaceAll('row.orders_material_price', 'row.materialPrice')
      template[0] = template[0].replaceAll('row.orders_rent_price', 'row.toolPrice')
    }
  }

  checkboxes.each(function () {
    $(this).on('input', async function (e) {
      if (!checkboxes[0].checked && !checkboxes[1].checked) {
        // проходимся по первым двум чекбоксам (hyra/material)
        for (let i = 0; i < 2; ++i)
          if (checkboxes[i] != this) {
            checkboxes[i].checked = true
          }
      }

      filterKey = {
        [checkboxes[0].name]: checkboxes[0].checked,
        [checkboxes[1].name]: checkboxes[1].checked,
        [checkboxes[2].name]: checkboxes[2].checked,
      };

      changeIncomeTooltipDate()

      await updateStats(false);
      updateChart(false);

      setTimeout(() => {
        console.log()
        if (filterKey.delivered) {
          $('.data-row').css('cursor', 'pointer')
        } else {
          $('.data-row').removeAttr('style')
        }
      }, 10)
    });
  });

  const routeChart = document.querySelector('[data-sellers-chart-route]').value;

  // Loading setter
  const setLoading = (isLoading) => {
    const action = isLoading ? 'add' : 'remove';
    document.getElementById('seller-stats-template').classList[action]('is-loading');
  };

  // State
  const state = {data: [], chart: [], colors: []};

  // Render
  const render = (state) => {
    console.log(state.data, 'render fn 32 line');

    // console.log(parentsOfTables)

    for (let i = 0; i < parentsOfTables.length; ++i) {
      template.innerHTML = nunjucks.renderString(template[i], {
        ...state,
        data: (state.data[0] && state.data[0].name === 'Jonas Magnusson') ? state.data.map(filterData) : state.data.reverse().map(filterData)
      });
    }

    const orders = selectById('order_lines');
    clearMarkup(orders, false);
    setLoadingFalse(orders);

    let ordersTotal = 0
    let maxOrdersCount = 0
    for (let i = 0; i < state.data.length; i++) {
      const element = filterKey.delivered ? state.data[i].deliveredOrders : state.data[i].orders
      maxOrdersCount = element > maxOrdersCount ? element : maxOrdersCount
      ordersTotal += element
    }

    document.getElementById('order_total').innerHTML = `&nbsp;${ordersTotal}`

    state.data
      .reverse()
      .map((value) => orders.insertAdjacentHTML('afterbegin', handleOrdersRowHtml(value, maxOrdersCount, state.colors)));
    // Set loading false
    setLoading(false);
  };

  const updateStats = async (needRequest = true, intervalInfo = '') => {
    const orders = selectById('order_lines');
    clearMarkup(orders);

    if (needRequest) {
      const response = await axios.get(route + '?interval=' + $('input[name=interval]:checked').val() + intervalInfo)
      state.data = response.data;
      state.data = state.data.filter(item => item.name !== 'Viachaslau Miadzvedzeu')

      for (let i = 0; i < response.data.length; i++) {
        state.colors[response.data[i].name] = (response.data[i].color != '' && response.data[i].color != 0 && response.data[i].color != '{User.color}') ? response.data[i].color: '';
      }
      // console.log(state.colors);
      // console.log(state, 'state')
    }

    render(state);
  };

  const countOfChartTotal = (chartData) => {
    let chartTotal = 0;
    for (let i = 1; i < chartData.length; ++i) {
      for (let j = 1; j < chartData[i].length; ++j) {
        chartTotal += chartData[i][j]
      }
    }
    const chartTotalPrice = document.getElementById('chart-total')
    chartTotalPrice.innerHTML = `&nbsp; ${formatNumber(chartTotal)} kr`
  }

  const updateChart = (isNeedRequest = true, intervalInfo = '') => {
    if (isNeedRequest) {
      const seller_stats_pc = selectById('seller-stats-pc');
      const seller_stats_mobile = selectById('seller-stats-mobile');
      const seller_chart = selectById('stats-chart');
      setLoadingTrue(seller_stats_pc);
      setLoadingTrue(seller_stats_mobile);
      setLoadingTrue(seller_chart);

      $.get(routeChart + '?interval=' + $('input[name=interval]:checked').val() + intervalInfo).done(function (response) {
        state.chart = response;
        console.log(response);
        for (let i = 0; i < response.length; i++) {
          state.colors[response[i].name] = (response[i].color != '' && response[i].color != 0 && response[i].color != '{User.color}') ? response[i].color: '';
        }
        // console.log(state.chart);
        state.chart = state.chart.filter(item => item.name !== 'Viachaslau Miadzvedzeu')
        renderSellersChart(state);
        calculateTheAmount()
      });
    } else {
      renderSellersChart(state);
      calculateTheAmount()
    }
  };

  const renderSellersChart = (state) => {
    console.log('rendering!!');
    const seller_chart = selectById('stats-chart');
    const seller_stats_pc = selectById('seller-stats-pc');
    const seller_stats_mobile = selectById('seller-stats-mobile');

    const chart = () => {
      let head = ['Day'];
      let body = [];
      let index = true;
      let colors = [];
      let userColors = {};

      const stats_chart = document.getElementById('stats-chart')
      const countOfDays = (state.chart[0]) ? Object.keys(state.chart[0].days).length : 0;

      state.chart.map(filterDataForChart).map((r) => {
        head.push(r.name);
        console.log('color item: ' + r.color);
        let selectedColor = (r.color && r.color != '{User.color}')?r.color:'#000000';
        colors.push(selectedColor);
        userColors[r.name] = selectedColor;
        if (index) {
          Object.keys(r.days).map((d) => {
            const year = new Date().getFullYear();
            let key = null;
            if (timeInterval === 'month' || (timeInterval === 'date' && sizeOfInterval > 0 && sizeOfInterval < 4) || timeInterval === 'weeks') {
              key = d.replace(`${year}-`, '')
              body[d] = [r.days[d].startDate, r.days[d].endDate, key, r.days[d].price]
            } else if (timeInterval === 'day' || timeInterval === 'week') {
              key = dateFormat(stats_chart, d.replace(`${year}-`, ''), countOfDays)
              body[d] = [key, r.days[d].price]
            } else if (timeInterval === 'date' && sizeOfInterval > 3) {
              key = moment(`${d.split(' ')[1]}-01`).format('MMMM YYYY')
              body[d] = [key, r.days[d].price]
            } else if (timeInterval === 'custom') {
              key = dateFormat(stats_chart, d.replace(`${year}-`, ''), countOfDays)
              body[d] = [key, r.days[d].price]
            }
          });
        } else {
          Object.keys(r.days).map((d) => {
            body[d] = body[d].concat([r.days[d].price]);
          });
        }
        index = false;
      });
      localStorage.setItem('userColors', JSON.stringify(userColors));
      let chartData = [];
      chartData.push(head);

      Object.values(body).map((d) => {
        if (timeInterval === 'month' ||
          (timeInterval === 'date' && sizeOfInterval > 0 && sizeOfInterval < 4) || timeInterval === 'weeks') {
          weekTitle(d)
        }
        d[0] += totalOfDate(d)
        chartData.push(Object.values(d));
      });

      // не совпадало по цветам, это нужно основательно переписать
      // const tempVar = chartData[0][4]
      // chartData[0][4] = chartData[0][5]
      // chartData[0][5] = tempVar

      console.log(chartData, 'chart data in the end');

      chartDisplay(chartData.length > 6)

      countOfChartTotal(chartData)

      // Standard google charts functionality is available as GoogleCharts.api after load
      var data = google.visualization.arrayToDataTable(chartData);
// console.log(colors);
      var options = {
        legend: 'none',
        title: '',
        // hAxis: { title: '', titleTextStyle: { color: '#333' } },
        // vAxis: { minValue: 0 },
        width: '100%',
        height: 332,

        colors: colors,
        chartArea: {left: 50, top: 20, width: "100%",},
        vAxis: {format: 'short'},
        hAxis: (timeInterval !== 'month') && (stats_chart.offsetWidth < (45 * countOfDays)) ? {
          direction: 1,
          slantedText: true,
          slantedTextAngle: 45
        } : {}
      };

      const shipping_1_chart = new GoogleCharts.api.visualization.ColumnChart(stats_chart);
      shipping_1_chart.draw(data, options);
    };

    state.chart.map((r) => {
      state.data.map((sel) => {
        if (sel.name === r.name) {
          sel.days = r.days;
        }
      });
    });

    for (let i = 0; i < parentsOfTables.length; ++i) {
      parentsOfTables[i].innerHTML = nunjucks.renderString(template[i], {
        ...state,
        data: (state.data[0] && state.data[0].name === 'Jonas Magnusson') ? state.data.map(filterData) : state.data.reverse().map(filterData)
      });
    }

    sellersTableSort()

    if (timeInterval === 'month') {
      const date = document.querySelectorAll('[data-week]')
      for (let i = 0; i < date.length; ++i) {
        const arr = date[i].innerHTML.split(' ')
        date[i].innerHTML = date[i].dataset.week + ' ' + arr[arr.length - 1]
      }
    }

    clearMarkup(seller_chart, false);
    GoogleCharts.load(chart);

    setLoadingFalse(seller_chart);
    setLoadingFalse(seller_stats_pc);
    setLoadingFalse(seller_stats_mobile);
  };

  (async function getSellersData() {
    await updateStats();
    updateChart();
  }())

  const timeintervalAppearance = (changed) => {


    // console.log(changed);

    if(changed) {
      const btnShowMore = document.querySelector('#show-more')
      btnShowMore.innerHTML = `${btnShowMore.dataset.showMore} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="">`
      const dateTimeinterval = document.querySelector('#date-timeinterval')
      const weekTimeinterval = document.querySelector('#week-timeinterval')
      const customTimeinterval = document.querySelector('#custom-timeinterval')
      hideInput(dateTimeinterval);
      hideInput(weekTimeinterval);
      hideInput(customTimeinterval);
    }


    if (timeInterval === 'day' || timeInterval === 'custom') {
      document.querySelector('.switch-button-label').classList.remove('d-none')
      document.querySelector('#custom-timeinterval').classList.remove('d-none')
      document.querySelector('#date-timeinterval').classList.add('d-none')
      document.querySelector('#week-timeinterval').classList.add('d-none')
    } else if (timeInterval === 'week' || timeInterval === 'weeks') {
      document.querySelector('.switch-button-label').classList.add('d-none')
      document.querySelector('#date-timeinterval').classList.add('d-none')
      document.querySelector('#custom-timeinterval').classList.add('d-none')
      document.querySelector('#week-timeinterval').classList.remove('d-none')
    } else {
      document.querySelector('.switch-button-label').classList.add('d-none')
      document.querySelector('#week-timeinterval').classList.add('d-none')
      document.querySelector('#custom-timeinterval').classList.add('d-none')
      document.querySelector('#date-timeinterval').classList.remove('d-none')
    }
  }

  const createRequestUrl = (value) => {
    if (value === 'custom') {
      return `&startDate=${$('#seller_date_c1').val()}&endDate=${$('#seller_date_c2').val()}`;
    }

    if (value === 'date' || value === 'weeks') {
      const interval = value === 'date' ? 'month-interval' : 'week-interval'
      const arr = []
      const monthPickers = document.querySelectorAll(`input[name=${interval}]`)
      monthPickers.forEach(item => {
        arr.push(item.value)
      })

      if (arr[0] && arr[1]) {
        if (new Date(arr[0]) > new Date(arr[1])) {
          const temp = arr[0]
          arr[0] = arr[1]
          arr[1] = temp
          monthPickers[0].value = arr[0]
          monthPickers[1].value = arr[1]
        }

        sizeOfInterval = timeInterval === 'date' ? monthDiff(new Date(arr[0]), new Date(arr[1])) + 1 : 0
        return timeInterval === 'date' ? `&startDate=${arr[0]}-01&endDate=${arr[1]}-01` : `&startDate=${arr[0]}&endDate=${arr[1]}`
      } else {
        return 'terminate'
      }
    }
  }

  $('input[name=interval]').on('click', async function (e) {
    // console.log(e.target.value);
    let changed =  e.target.value !== timeInterval && e.target.value != 'custom' && e.target.value != 'weeks' && e.target.value != 'month';
    timeInterval = e.target.value;


    const intervalInfo = createRequestUrl(this.value);
    if (intervalInfo === 'terminate') return;

    timeintervalAppearance(changed)

    filterKey.delivered = true
    document.getElementById('swich').checked = true
    changeIncomeTooltipDate()

    await updateStats(true, intervalInfo);
    updateChart(true, intervalInfo);
  });

  $('#seller-stats-pc').on('click', '.data-row', function (e) {
    if (!filterKey.delivered && timeInterval === 'day') {
      return
    }

    state.chart.map((r) => {
      state.data.map((sel) => {
        if (sel.name === r.name) {
          sel.days = r.days;
        }
      });
    });
    this.nextElementSibling.classList.toggle('d-none');
  });

  $('#seller-stats-mobile').on('click', '.flex-wrap', function (e) {
    try {
      if (!filterKey.delivered && timeInterval === 'day') {
        return
      }

      state.chart.map((r) => {
        state.data.map((sel) => {
          if (sel.name === r.name) {
            sel.days = r.days;
          }
        });
      });
      this.nextElementSibling.classList.toggle('d-none');
    } catch (error) {
      // срабатывает когда нажимаю на блок Total в мобильной версии
    }
  });
}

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

function getColorByName(key) {
  /*let storedColors = localStorage.getItem('userColors');
  if (storedColors) {
    storedColors = JSON.parse(storedColors);
  } else {*/
    let storedColors = {
      'Jonas Magnusson': '#208BC8',
      'Filip Magnusson': '#EECB3F',
      'André Inglander': '#A0BA2C',
      'Dennis Jordell': '#F87F02',
      'Göran Mikalsen': '#5FB3CE',
      'Stefan Söderborg': '#009688',
      'David Sandin': '#d31732',
    };
  // }

  return storedColors[key] ?? '#f2f2f2';
}

const getLabelCoords = (value) => {
  if (value <= 14) return 60 + 'px';
  if (value >= 92) return 92 + '%';
  return value + '%';
};

const formatNumber = (number) => new Intl.NumberFormat('sv', {currency: 'SEK'}).format(Math.round(number));

const getDotCoords = (value, total) => {
}

const handleOrdersRowHtml = (data, maxOrdersCount, colorsData) => {
  let {name} = data,
    orders = filterKey.delivered ? data.deliveredOrders : data.orders

  const percent = getDotCoords(orders, maxOrdersCount)
  const _name = name.split(' ')[0];

  return `
  <div class="stats-line-container">
    <div class="stats-line-user mb-2 between align-items-center" style="position:relative;left: calc(${getLabelCoords(
    percent
  )} - 68px)">
      <div class="stats-line-name">${_name}</div>
      <div class="stats-line-avatar ml-2 mr-2">
        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="13.5" cy="13.5" r="12.5" fill="white" stroke="${colorsData[name]}" stroke-width="2" />
          <g clip-path="url(#clip0)">
            <path d="M13.5012 5.28261C11.1534 5.28261 9.23413 7.20185 9.23413 9.5497C9.23413 11.8975 11.1534 13.8168 13.5012 13.8168C15.8491 13.8168 17.7683 11.8975 17.7683 9.5497C17.7683 7.20185 15.8491 5.28261 13.5012 5.28261Z" fill="${colorsData[name]}" />
            <path d="M20.8242 17.2267C20.7124 16.9472 20.5634 16.6864 20.3957 16.4441C19.5385 15.177 18.2155 14.3385 16.7249 14.1335C16.5385 14.1149 16.3336 14.1522 16.1845 14.264C15.4019 14.8416 14.4702 15.1397 13.5012 15.1397C12.5323 15.1397 11.6006 14.8416 10.818 14.264C10.6689 14.1522 10.464 14.0963 10.2776 14.1335C8.78695 14.3385 7.44534 15.177 6.60684 16.4441C6.43914 16.6864 6.29006 16.9659 6.17828 17.2267C6.12239 17.3385 6.14101 17.469 6.1969 17.5808C6.34598 17.8416 6.5323 18.1025 6.7 18.3261C6.96086 18.6802 7.24037 18.9969 7.55716 19.2951C7.81801 19.5559 8.11614 19.7982 8.41431 20.0404C9.88634 21.1398 11.6565 21.7174 13.4826 21.7174C15.3087 21.7174 17.0789 21.1398 18.5509 20.0404C18.8491 19.8168 19.1472 19.5559 19.4081 19.2951C19.7062 18.9969 20.0044 18.6801 20.2653 18.3261C20.4516 18.0839 20.6193 17.8416 20.7684 17.5808C20.8615 17.469 20.8801 17.3385 20.8242 17.2267Z" fill="${colorsData[name]}" />
          </g>
          <defs>
            <clipPath id="clip0">
              <rect width="16.4348" height="16.4348" fill="white" transform="translate(5.28271 5.28261)" />
            </clipPath>
          </defs>
        </svg>
      </div>
      <div class="">
        ${orders}
      </div>
    </div>
    <div class="stats-line">
      <div class="stats-line-dot" style="left: calc(${
    percent
  }% - 10px);background:${colorsData[name]}"></div>
      <div class="stats-line-bg" style="width: ${
    percent
  }%;background:${colorsData[name]}"></div>
    </div>
  </div>
  `;
};

if (document.querySelectorAll('div[data-device]').length > 0) {
  const tableHandler = (tables) => {
    const showNeededTable = (tables) => {
      const breakpoint = 1000;
      if (window.innerWidth < breakpoint) {
        tables[0].classList.add('d-none')
        tables[1].classList.remove('d-none')
      } else {
        tables[1].classList.add('d-none')
        tables[0].classList.remove('d-none')
      }
    }
    window.addEventListener('resize', () => {
      showNeededTable(tables)
    })
    showNeededTable(tables)
  }

  const tables = document.querySelectorAll('div[data-device]')
  tableHandler(tables)
}

const showInput = (container) => {
  container.classList.add('show-dateinterval')
}

const hideInput = (container) => {
  container.classList.remove('show-dateinterval')
}

const moreDateToggle = container => {
  const btnShowMore = document.querySelector('#show-more')
  if (!container.classList.contains('show-dateinterval')) {
    showInput(container)
    btnShowMore.innerHTML = `${btnShowMore.dataset.hide} <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="">`
  } else {
    hideInput(container)
    btnShowMore.innerHTML = `${btnShowMore.dataset.showMore} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="">`
  }
}

if (exists(document.querySelector('#show-more'))) {
  const btnShowMore = document.querySelector('#show-more')
  const dateTimeinterval = document.querySelector('#date-timeinterval')
  const weekTimeinterval = document.querySelector('#week-timeinterval')
  const customTimeinterval = document.querySelector('#custom-timeinterval')


  btnShowMore.addEventListener('click', () => {
    // console.log(timeInterval);
    if (timeInterval === 'month' || timeInterval === 'date') {
      moreDateToggle(dateTimeinterval)
    } else if (timeInterval === 'week' || timeInterval === 'weeks') {
      moreDateToggle(weekTimeinterval)
    } else if (timeInterval === 'day') {
      moreDateToggle(customTimeinterval)
    }
  })
}

const chartDisplay = (isColumn) => {
  const chartAndLines = document.getElementById('inconme-chart-and-oders-lines')
  if (isColumn) {
    chartAndLines.className += ' flex-column'
    chartAndLines.childNodes[3].className += ' mt-4 ml-0'
  } else {
    chartAndLines.classList.remove('flex-column')
    chartAndLines.childNodes[3].classList.remove('mt-4', 'ml-0')
  }
}

const sellersTableSort = () => {
  const sellersTable = document.getElementById('seller-stats-pc')
  const rows = sellersTable.querySelectorAll('[data-row]')
  const columnsTitle = sellersTable.getElementsByClassName('statistic-table-title')

  const totalRow = document.getElementById('total-amount')
  // set text color black
  totalRow.querySelector('label').setAttribute('for', '')

  let rowsToSort = []
  for (let i = 0; i < rows.length; i++) {
    // hide Slava
    if (rows[i].querySelector('span').innerHTML !== 'Viachaslau Miadzvedzeu') {
      rowsToSort.push(rows[i])
    }
  }

  let sortingCol = '',
    sortingFlag = ''
  for (let i = 0; i < columnsTitle.length; i++) {
    columnsTitle[i].onclick = (e) => {
      if (e.target.className === 'fas fa-caret-down' || e.target.className === 'fas fa-caret-up') {
        onClickHandler(e.target.parentElement.parentElement);
      } else {
        onClickHandler(e.target)
      }
    }
  }

  const onClickHandler = (activeCol) => {
    sortingCol = fromCamelCaseToKebabCase(Object.keys(activeCol.dataset)[1])
    showNeededArrows(activeCol)
    const sortedRows = rowsToSort.sort(compareFunction)
    renderNewSellersTable()
  }

  const showNeededArrows = (activeCol) => {
    if (activeCol.dataset.sorting === 'off') {
      sortingFlag = 'down'
    } else if (activeCol.dataset.sorting === 'down') {
      sortingFlag = 'up'
    } else if (activeCol.dataset.sorting === 'up') {
      sortingFlag = 'off'
      if (activeCol === columnsTitle[2]) {
        onClickHandler(columnsTitle[0])
        return
      }
      onClickHandler(columnsTitle[2])
      return
    }

    for (let i = 0; i < columnsTitle.length; i++) {
      columnsTitle[i].dataset.sorting = 'off'
    }

    activeCol.dataset.sorting = sortingFlag

    for (let i = 0; i < columnsTitle.length - 1; i++) {
      if (columnsTitle[i].dataset.sorting === 'up') {
        columnsTitle[i].querySelector('[data-sort-icon]').innerHTML = "<i class='fas fa-caret-up' style='margin-top: 7px;'></i>" // .className = 'fas fa-caret-up'
      } else if (columnsTitle[i].dataset.sorting === 'down') {
        columnsTitle[i].querySelector('[data-sort-icon]').innerHTML = "</i><i class='fas fa-caret-down' style='margin-top: 7px;'></i>" // .className = 'fas fa-caret-down'
      } else {
        columnsTitle[i].querySelector('[data-sort-icon]').innerHTML = ''
        // "<i class='fas fa-caret-up' style='height: 10px;'> </i><i class='fas fa-caret-down'></i>"
      }
    }
    activeCol.dataset.sorting = sortingFlag
  }

  const compareFunction = (a, b) => {
    a = a.querySelector(`[data-${sortingCol}]`)
    b = b.querySelector(`[data-${sortingCol}]`)

    if (sortingCol === 'price') {
      a = a.firstChild.innerHTML
      b = b.firstChild.innerHTML
    } else if (sortingCol === 'name') {
      a = a.querySelector('label').querySelector('span').innerHTML
      b = b.querySelector('label').querySelector('span').innerHTML
      a = a.toLowerCase()
      b = b.toLowerCase()

      if (sortingFlag === 'down') {
        if (a < b) {
          return -1;
        }
        if (a > b) {
          return 1;
        }
      } else if (sortingFlag === 'up') {
        if (a > b) {
          return -1;
        }
        if (a < b) {
          return 1;
        }
      }
      return 0;
    } else {
      a = a.innerHTML
      b = b.innerHTML
    }

    a = displayFormatToNumber(a.split(''))
    b = displayFormatToNumber(b.split(''))

    if (sortingFlag === 'down') {
      return b - a
    } else if (sortingFlag === 'up') {
      return a - b
    }
  }

  const renderNewSellersTable = () => {
    for (let i = rows.length - 1; i >= 0; i--) {
      rows[i].remove()
    }

    for (let i = 0; i < rowsToSort.length; i++) {
      sellersTable.appendChild(rowsToSort[i])
    }

    sellersTable.appendChild(totalRow)
  }

  onClickHandler(columnsTitle[2])
}

const fromCamelCaseToKebabCase = (str) => str.replace(/[A-Z]/g, letter => `-${letter.toLowerCase()}`)

const displayFormatToNumber = (str) => {
  str = str.filter(item => {
    return !isNaN(item)
  })

  return Number(str.join(''))
}
