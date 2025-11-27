import {
  primary,
  primaryAlt,
  secondary,
  secondaryAlt,
  secondaryAlt2,
  link,
  error
} from './colors'

export default `
  .p-button {
    font-size: 16px;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    outline: none;
    display: flex;
    justify-content: center;
    align-items: center;
    line-height: 24px;
    height: 40px;
    gap: 0.5rem;
    white-space: nowrap;
    padding: 0 24px;
    transition: none;
  }

  .p-button:focus {
    box-shadow: 0 2px 2px #00000040;
  }

  .p-button-label {
    flex: 0 0 auto;
  }

  /*
   *	Button Primary
   */
  .p-button.primary {
    color: ${primary.textColor};
    background: ${primary.bgColor};
  }
  .p-button.primary:hover {
    background: ${primary.bgColorHover};
  }
  .p-button.primary:active {
    background: ${primary.bgColorActive};
  }
  .p-button.primary[disabled] {
    color: ${primary.textColorDisabled};
    background: ${primary.bgColorDisabled};
  }

  /*
   *	Button Primary Alt
   */
  .p-button.primary-alt {
    color:      ${primaryAlt.textColor};
    background: ${primaryAlt.bgColor};
  }
  .p-button.primary-alt:hover {
    background: ${primaryAlt.bgColorHover};
  }
  .p-button.primary-alt:active {
    background: ${primaryAlt.bgColorActive};
  }
  .p-button.primary-alt[disabled] {
    color:      ${primaryAlt.textColorDisabled};
    background: ${primaryAlt.bgColorDisabled};
  }

  /*
   *	Button Secondary
   */
  .p-button.secondary {
    color: ${secondary.textColor};
    background: ${secondary.bgColor};
  }
  .p-button.secondary:hover {
    background: ${secondary.bgColorHover};
  }
  .p-button.secondary:active {
    background: ${secondary.bgColorActive};
  }
  .p-button.secondary[disabled] {
    color: ${secondary.textColorDisabled};
    background: ${secondary.bgColorDisabled};
  }

  /*
   *	Button Secondary Alt
   */
  .p-button.secondary-alt {
    color: ${secondaryAlt.textColor};
    background: transparent;
    border: 1px solid #415963;
  }
  .p-button.secondary-alt:hover {
    background: ${secondaryAlt.bgColorHover};
    border: 1px solid ${secondaryAlt.borderColorHover};
  }
  .p-button.secondary-alt:active {
    background: ${secondaryAlt.bgColorActive};
    border: 1px solid ${secondaryAlt.borderColorActive};
  }
  .p-button.secondary-alt[disabled] {
    color: ${secondaryAlt.textColorDisabled};
    background: transparent;
    border: 1px solid ${secondaryAlt.borderColorDisabled};
  }

  /*
   *	Button Secondary Alt 2
   */
  .p-button.secondary-alt2 {
    color: ${secondaryAlt2.textColor};
    background: ${secondaryAlt2.bgColor};
    border: 1px solid ${secondaryAlt2.borderColor};
  }
  .p-button.secondary-alt2:hover {
    background: ${secondaryAlt2.bgColorHover};
    border: 1px solid ${secondaryAlt2.borderColorHover};
  }
  .p-button.secondary-alt2:active {
    background: ${secondaryAlt2.bgColorActive};
    border: 1px solid ${secondaryAlt2.borderColorActive};
  }
  .p-button.secondary-alt2[disabled] {
    color: ${secondaryAlt2.textColorDisabled};
    background: ${secondaryAlt2.bgColorDisabled};
    border: 1px solid ${secondaryAlt2.borderColorDisabled};
  }

  /*
   *	Button Link
   */
  .p-button.link {
    color: ${link.textColor};
    background: transparent;
  }
  .p-button.link:hover {
    color: ${link.textColorHover};
    background: transparent;
  }
  .p-button.link:active {
    background: transparent;
  }
  .p-button.link[disabled] {
    color: ${link.textColorDisabled};
  }

  /*
   *	Button Error
   */
  .p-button.error {
    color: ${error.textColor};
    background: transparent;
    border: 1px solid ${error.borderColor};
  }
  .p-button.error:hover {
    color: ${error.textColorHover};
    background: ${error.bgColorHover};
    border: 1px solid ${error.borderColorHover};
  }
  .p-button.error:active {
    color: ${error.textColorActive};
    background: ${error.bgColorActive};
    border: 1px solid ${error.borderColorActive};
  }
  .p-button.error[disabled] {
    color: ${error.textColorDisabled};
    border: 1px solid ${error.borderColorDisabled};
  }

  /*
   *	Button small
   */
  .p-button.small {
    height: 32px;
  }
`