const container   = document.querySelector('.container');
const registerBtn = document.querySelector('.register-btn');
const loginBtn    = document.querySelector('.login-btn');

// Register button - active class add karo
registerBtn.addEventListener('click', () => {
    container.classList.add('active');
});

// Login button - active class hatao
loginBtn.addEventListener('click', () => {
    container.classList.remove('active');
});