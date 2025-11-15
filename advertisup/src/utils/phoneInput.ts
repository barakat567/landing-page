import intlTelInput from 'intl-tel-input'

const DATA_FLAG = 'intlTelInputReady'
const loadUtils = () => import('intl-tel-input/utils')

export function initializePhoneInputs(root: Document | HTMLElement = document): void {
  const inputs = root.querySelectorAll<HTMLInputElement>('[data-intl-phone]')

  inputs.forEach((input) => {
    if (input.dataset[DATA_FLAG] === 'true') return

    const initialCountry = (input.dataset.initialCountry || 'eg') as any

    intlTelInput(input, {
      initialCountry,
      separateDialCode: true,
      nationalMode: false,
      autoPlaceholder: 'polite',
      loadUtils,
    })

    input.dataset[DATA_FLAG] = 'true'
  })
}
