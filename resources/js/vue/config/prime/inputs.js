import { main, grey, functional, system } from './colors'

export default `
  /*
   *	Inputs
   */
  .p-inputtext {
    font-size: 14px;
    color: ${main.grey};
    border: 1px solid ${functional.stroke};
    border-radius: 4px;
    transition: none;
  }

  .p-inputtext:not([disabled]):hover {
    border-color: ${main.grey};
  }

  .p-inputtext:focus {
    outline: 2px solid ${main.paleGreen};
    border: 1px solid ${main.paleGreen};
    box-shadow: none;
  }

  .p-inputtext:focus:not([disabled]):hover {
    border: 1px solid ${main.paleGreen};
  }

  .p-inputtext::placeholder {
    color: ${functional.stroke};
  }

  .p-inputtext.p-invalid {
    border: 1px solid ${system.red};
  }

`