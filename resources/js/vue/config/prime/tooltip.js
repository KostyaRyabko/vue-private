import {
  main,
  functional,
  secondary,
  link,
} from './colors'

export default `
  /*
   *	Tooltip
   */
  .p-tooltip {
    transition: none;
  }

  .p-tooltip-text {
    color: ${link.textColor};
    box-shadow: 0 4px 8px #00000030;
    text-align: center;
    background: ${secondary.bgColor};
  }
    
  .p-tooltip.p-tooltip-top .p-tooltip-arrow {
    border-top-color: ${secondary.bgColor};
  }
  .p-tooltip.p-tooltip-bottom .p-tooltip-arrow,
  .p-tooltip.p-tooltip-left   .p-tooltip-arrow,
  .p-tooltip.p-tooltip-right  .p-tooltip-arrow {
    display: none;
  }
`