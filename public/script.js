const wrapper = document.querySelector('.wrapper');
const signUpLink = document.querySelector('.signUp-link');
const signInLink = document.querySelector('.signIn-link');

signUpLink.addEventListener('click', (e) => {
    e.preventDefault(); // Evita que el enlace recargue la página
    wrapper.classList.add('animate-signIn');
    wrapper.classList.remove('animate-signUp');
});

signInLink.addEventListener('click', (e) => {
    e.preventDefault();
    wrapper.classList.add('animate-signUp');
    wrapper.classList.remove('animate-signIn');
});