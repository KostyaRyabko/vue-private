import { ctxmenu } from 'ctxmenu';

export default class OrderContextMenu {
  /**
   * @param {{
   *   assignToDriverText: string,
   *   assignToDriverOnClick: function,
   *   drivers: {
   *     name: string,
   *     id: number,
   *   }[]
   * }} config
   */
  constructor(config) {
    this.config = {
      assignToDriverText: 'Assign to driver',
      drivers: [],
      assignToDriverOnClick: () => {},
      ...config,
    };
  }

  show(e) {
    const order = e.target.closest('.driver-order');

    const assignToDriverOptions = this.config.drivers.map((driver) => ({
      text: driver.name,
      action: () => {
        this.config.assignToDriverOnClick(driver, order);
      }
    }));

    ctxmenu.show([
      { text: this.config.assignToDriverText },
      ...assignToDriverOptions,
    ], e);
  }
}
