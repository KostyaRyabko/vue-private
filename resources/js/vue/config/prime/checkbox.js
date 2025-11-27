import { contrast, primary } from './colors'

export default `
  /*
   *	Checkbox
   */
  .p-checkbox {
    width: 24px;
    height: 24px;
  }

  .p-checkbox-box {
    background: #fff;
    border: 1px solid ${contrast['green-grey']};
    border-radius: 2px;
    width: 100%;
    height: 100%;
    transition: none;
  }

  .p-checkbox-box:hover {
    border: 1px solid ${contrast['green-grey-dark']};
  }

  .p-checkbox-box.p-highlight {
    color: #fff;
    background: ${primary.spruce};
  }

  .p-checkbox-box.p-focus {
    box-shadow: none;
  }
`