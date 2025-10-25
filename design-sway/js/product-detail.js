const selectOtherAddressButton = document.querySelector('.js-selectOtherAddress');

const currentAddressInfoBlock = document.querySelector('.js-currentAddress');

const otherAddressesInfoBlock = document.querySelector('.js-otherAddresses');

const handleSelectOtherAddress = () => {
    currentAddressInfoBlock.classList.add('d-none')
    otherAddressesInfoBlock.classList.remove('d-none')
    // load more addresses data here
}

selectOtherAddressButton.addEventListener('click', handleSelectOtherAddress)
