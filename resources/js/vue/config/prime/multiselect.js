import {
  main,
  functional,
  // primary,
  // primaryAlt,
  secondary,
  contrast,
  // secondaryAlt,
  // link,
  // error
} from './colors'

export default `
  /*
   *	MultiSelect
   */
   .p-multiselect {
    color: ${main.grey};
    border-color: ${functional.stroke};
    min-height: 40px;
    transition: none;
  }

  .p-multiselect-label {
    font-size: 0.875rem;
    color: ${functional.stroke};
    padding: 3px 16px;
    transition: none;
    display: flex;
    flex-wrap: wrap;
    gap: 4px 0;
  }

  .p-multiselect-label-container {
    display: flex;
    align-items: center;
  }

  .p-multiselect-token {
    background: #F5F8FA;
    border: 1px solid #CEDADE;
    height: 30px;
    border-radius: 4px;
    padding: 2px 8px;
  }

  .p-multiselect-items-wrapper::-webkit-scrollbar {
    width: 4px;
  }

  .p-multiselect-items-wrapper::-webkit-scrollbar-thumb {
    background: rgba(194, 207, 224, 0.50);
    border-radius: 2px;
  }
  
  .p-multiselect-items-wrapper::-webkit-scrollbar-track {
    background: #fff;
  }

  .p-multiselect-item {
    border-radius: 4px;
    height: 44px;
    line-height: 44px;
    margin: 4px 0;
    padding: 0 16px;
  }

  .p-multiselect:not(.p-disabled):hover {
    border-color: ${contrast['green-grey-dark']};
  }

  .p-multiselect:not(.p-disabled):hover .p-multiselect-label {
    transition: none;
  }

  .p-multiselect.p-focus {
    outline: 2px solid #CCEBDB;
    box-shadow: none;
  }

  .p-multiselect.p-focus:not(.p-disabled):hover {
    border-color: ${functional.stroke};
  }

  .p-multiselect-item:hover {
    background: #d2deef99;
  }

  .p-multiselect-item.p-highlight {
    color: #4A6671;
    background: #D2DEEF;
  }
  
  .p-multiselect-item:not(:hover):not(.p-highlight).p-focus {
    background: none;
  }
  
  .p-multiselect-panel {
    padding-right: 4px;
    transition: none;
  }

  .p-multiselect-items {
    margin: 0;
    padding: 4px;
  }

  .p-multiselect-footer {
    background: #fff;
    padding: 0 8px 8px;
  }

  .p-multiselect-footer a {
    background: #F5F8FA;
    display: flex;
    gap: 8px;
    padding: 8px;
  }
`