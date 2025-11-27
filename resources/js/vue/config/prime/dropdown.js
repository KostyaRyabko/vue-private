import {
  main,
  functional,
  contrast,
} from './colors'

export default `
  /*
   * Dropdown
   */
  .p-dropdown {
    color: ${main.grey};
    border-color: ${functional.stroke};
    height: 40px;
    transition: none;
  }

  .p-dropdown-label {
    font-family: Mulish, sans-serif;
    display: flex;
    align-items: center;
    padding: 0 16px;
  }

  .p-dropdown.tabs > .p-dropdown-label {
    padding: 0 10px;
  }

  .p-dropdown.tabs > .p-dropdown-trigger {
    display: none;
  }

  .p-dropdown-label.p-inputtext {
    color: ${functional.stroke};
    border: none;
  }

  .p-dropdown-items-wrapper::-webkit-scrollbar {
    width: 4px;
  }

  .p-dropdown-items-wrapper::-webkit-scrollbar-thumb {
    background: rgba(194, 207, 224, 0.50);
    border-radius: 2px;
  }
  
  .p-dropdown-items-wrapper::-webkit-scrollbar-track {
    background: #fff;
  }

  .p-dropdown-item {
    border-radius: 4px;
    height: 44px;
    line-height: 44px;
    margin: 4px 0;
    padding: 0 16px;
  }

  .p-dropdown:not(.p-disabled):hover {
    border-color: ${contrast['green-grey-dark']};
  }

  .p-dropdown:not(.p-disabled):hover .p-dropdown-label {
    transition: none;
  }

  .p-dropdown.p-focus {
    outline: 2px solid #CCEBDB;
    box-shadow: none;
  }


  .p-dropdown.p-focus:not(.p-disabled):hover {
    border-color: ${functional.stroke};
  }

  .p-dropdown.p-focus .p-dropdown-label.p-inputtext,
  .p-dropdown.p-focus:not(.p-disabled):hover .p-dropdown-label.p-inputtext {
    outline: none;
    border: none;
    box-shadow: none;
  }

  .p-dropdown-item:hover {
    background: #d2deef99;
  }

  .p-inputwrapper-filled .p-dropdown-label.p-inputtext {
    color: ${main.grey};
  }

  .p-dropdown-item.p-highlight {
    color: #4A6671;
    background: #D2DEEF;
  }

  .p-dropdown-panel {
    padding-right: 4px;
    transition: none;
  }

  .p-dropdown-panel .p-dropdown-header {
    background: none;
    border: none;
    padding: 4px;
  }

  .p-dropdown-filter-container {
    display: flex;
    align-items: center;
  }

  .p-dropdown-filter.p-inputtext {
    margin-right: -28px;
    padding: 8px 28px 8px 12px;
  }

  .p-dropdown-filter.p-inputtext:not([disabled]):hover,
  .p-dropdown-filter.p-inputtext:not([disabled]):focus,
  .p-dropdown-filter.p-inputtext:not([disabled]):focus:hover {
    border-color: ${contrast['green-grey-dark']};
    outline: none;
  }

  .p-dropdown-items {
    margin: 0;
    padding: 4px;
  }

  .p-dropdown-footer {
    background: #fff;
    padding: 0 8px 8px;
  }

  .p-dropdown-footer a {
    background: #F5F8FA;
    display: flex;
    gap: 8px;
    padding: 8px;
  }
`