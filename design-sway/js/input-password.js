const passwordInputs = document.querySelectorAll('.js-password-input');
Array.from(passwordInputs, (passwordInput) => {
    const eye = passwordInput.querySelector('.eye');
    const input = passwordInput.querySelector('input')

    if (!eye) return

    // Show/hide character in password input
    eye.addEventListener('click', function() {
        const endPosition = input.value.length;

        eye.classList.toggle('eye--open');
        eye.classList.toggle('eye--close');
        input.type === 'password'
            ? (input.type = 'text')
            : (input.type = 'password');
            input.setSelectionRange(endPosition, endPosition);
            input.focus();
    });
});
