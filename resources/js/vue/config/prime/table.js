import {
  main,
  functional,
  primary,
  secondary,
} from './colors'

export default `
  /*
   *	Data table
   */
  .p-datatable-wrapper {
    border: 1px solid ${functional.stroke};
    border-radius: 6px;
  }

  .p-datatable-thead > tr > th {
    font-size: 1.125rem;
    background: ${secondary.bgColor};
  }

  .p-datatable-tbody > tr > td {
    font-size: 1rem;
    color: ${primary.spruce};
    height: 48px;
    padding: 10px 16px;
  }
`