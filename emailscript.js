document.querySelector('form').addEventListener('submit', function (e) {
    const emailField = this.querySelector('input[name="email"]');
    const email = emailField.value.trim();
    const emailreg = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i;
 
    if (!emailreg.test(email)) {
       alert('Enter a valid email format');
       emailField.focus();
       e.preventDefault(); // Prevent form submission
    }
 });