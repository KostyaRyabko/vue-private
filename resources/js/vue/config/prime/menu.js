import {
  main,
  functional,
} from './colors'

export default `
  /*
   *	Menu
   */
   .p-menu {
     color: ${main.grey};
     box-shadow: 0 6px 12px rgba(0, 0, 0, 10%);
     padding: 0;
     transition: none;
  }

  .p-menu-list {
    margin: 0;
  }

  .p-menuitem-content {
    display: flex;
    align-items: center;
  }

  .p-menuitem-content a {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 8px 16px;
    cursor: pointer;
  }

  .p-menuitem.p-focus:not(:hover) .p-menuitem-content {
    background: none;
  }
`