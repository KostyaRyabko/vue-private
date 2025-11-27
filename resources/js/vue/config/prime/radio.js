import { main, grey } from './colors'

export default `
  /*
   *	RadioButton
   */
  .radio {
    display: flex;
    align-items: center;
  }

  .p-radiobutton {
    transition: none;
  }

  .p-radiobutton + label {
    font-weight: 700;
    color: ${main.grey};
    margin: 0;
  }

  .p-radiobutton-disabled + label {
    color: ${grey[3]};
    cursor: default;
  }

  .p-radiobutton-icon {
    background: ${main.grey};
    width: 10px;
    height: 10px;
    transition: none;
  }

  .p-radiobutton-box {
    background: #ffffff;
    border: 1px solid ${grey[50]};
    width: 20px;
    height: 20px;
    box-shadow: none;
    transition: none;
  }

  .p-radiobutton-box:hover,
  .radio:hover .p-radiobutton-box:not(.p-disabled) {
     border: 1px solid ${main.grey};
  }

  .p-radiobutton-box.p-focus {
     border: 1px solid ${main.grey};
     // outline: 2px solid ${main.paleGreen};
  }

  .p-radiobutton-box.p-disabled {
    background: ${grey[6]};
    border: 1px solid ${grey[40]};
  }

  .p-radiobutton-box.p-disabled .p-radiobutton-icon {
    background: ${grey[50]};
  }
`