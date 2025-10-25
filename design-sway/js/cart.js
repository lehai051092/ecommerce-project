//query
const editDeliveryAddressButton = document.querySelector('.js-editDeliveryAddress')

const saveDeliveryAddressButton = document.querySelector('.js-saveDeliveryAddress')

const currentAddressDom = document.querySelector('.js-currentAddress')

const otherAddressesDom = document.querySelector('.js-otherAddress')

const editAddressButton = document.querySelector('.js-editAddress')

const saveAddressButton = document.querySelector('.js-saveAddress')

const editAddressForm = document.querySelector('.js-editAddressForm')

// function
const editDeliveryAddress = () => {
    currentAddressDom.classList.add('d-none')
    otherAddressesDom.classList.remove('d-none')
    editDeliveryAddressButton.classList.add('d-none')
    saveDeliveryAddressButton.classList.remove('d-none')
}

const saveDeliveryAddress = () => {
    currentAddressDom.classList.remove('d-none')
    otherAddressesDom.classList.add('d-none')
    editDeliveryAddressButton.classList.remove('d-none')
    saveDeliveryAddressButton.classList.add('d-none')
    // handle save address blow...
}

const editAddress = () => {
    saveDeliveryAddressButton.classList.add('d-none')
    saveAddressButton.classList.remove('d-none')
    otherAddressesDom.classList.add('d-none')
    editAddressForm.classList.remove('d-none')
}

const saveAddress = () => {
    saveDeliveryAddressButton.classList.remove('d-none')
    saveAddressButton.classList.add('d-none')
    editAddressForm.classList.add('d-none')
    otherAddressesDom.classList.remove('d-none')
    // handle save address blow
}

// addEventListener
if (editDeliveryAddressButton) {
    editDeliveryAddressButton.addEventListener('click', editDeliveryAddress)
}

if (saveDeliveryAddressButton) {
    saveDeliveryAddressButton.addEventListener('click', saveDeliveryAddress)
}

if (editAddressButton) {
    editAddressButton.addEventListener('click', editAddress)
}

if (saveAddressButton) {
    saveAddressButton.addEventListener('click', saveAddress)
}
