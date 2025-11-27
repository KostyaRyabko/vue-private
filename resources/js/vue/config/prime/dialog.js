import {
  main,
  functional,
} from './colors'

export default `
  /*
   *	Dialog
   */
  .p-dialog-mask {
    padding: 16px;
  }

  .p-dialog {
    font-weight: 700;
    background: #ffffff;
    border-radius: 1.25rem;
    flex: 0 1 384px;
    max-height: 98%;
    margin: 0;
    padding: 32px 12px;
    z-index: 1;
  }

  .p-dialog.dialog {
    flex: 0 1 512px;
    max-width: 512px;
  }

  .p-dialog-header {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
    display: flex;
    justify-content: space-between;
    padding: 0 12px;
  }
  
  .p-dialog-header .p-dialog-header-icon:focus {
    outline: none;
    box-shadow: none;
  }

  .p-dialog-content {
    font-size: 1rem;
    font-weight: 400;
    text-align: center;
    margin-top: 24px;
    padding: 0 12px;
  }

  .p-dialog-content::-webkit-scrollbar {
    width: 4px;
  }

  .p-dialog-content::-webkit-scrollbar-thumb {
    background: rgba(194, 207, 224, 0.50);
    border-radius: 2px;
  }
  
  .p-dialog-content::-webkit-scrollbar-track {
    background: #fff;
  }

  .p-dialog-footer {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 40px;
    padding: 0 12px;
  }

  .modal-dialog.dialog .p-dialog-footer {
    justify-content: flex-end;
  }

  .p-dialog-footer button {
    flex: 0 1 auto;
  }

  .p-dialog-footer:has(button:first-child:last-child) {
    justify-content: center;
  
    button {
      flex: 1 1 auto;
    }
  }

  @media (max-width: 480px) {
    .p-dialog-footer {
      justify-content: center;
      flex-wrap: wrap-reverse;

      button {
        white-space: nowrap;
        flex-wrap: nowrap;
        flex: 1 0 200px;
      }
    }
  }
`