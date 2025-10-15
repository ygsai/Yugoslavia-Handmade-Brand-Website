const paymentSelect = document.querySelector('select[name="method"]');
const cardDetails = document.querySelector('.card-details');

paymentSelect.addEventListener('change', function () {
    if (this.value === 'pay with card') {
        cardDetails.style.display = 'block';
    } else {
        cardDetails.style.display = 'none';
    }
});

// Format card number with spaces
document.getElementById('cardNumber').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/g, '');
    if (value.length > 0) {
        value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
    }
    e.target.value = value;
});

// Format expiry date as MM/YY
document.getElementById('expiryDate').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// Client-side validation - simplified to just format checks
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Only basic format validation in JS
    if (document.getElementById('paymentMethod').value === 'pay with card') {
        const cardNumber = document.getElementById('cardNumber').value.replace(/\s+/g, '');
        if (cardNumber.length !== 16) {
            document.getElementById('cardNumberError').textContent = 'Card number must be 16 digits';
            isValid = false;
        } else {
            document.getElementById('cardNumberError').textContent = '';
        }
        
        const expiryDate = document.getElementById('expiryDate').value;
        if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
            document.getElementById('expiryDateError').textContent = 'Use MM/YY format';
            isValid = false;
        } else {
            document.getElementById('expiryDateError').textContent = '';
        }
        
        const cvv = document.getElementById('cvv').value;
        if (cvv.length < 3 || cvv.length > 4) {
            document.getElementById('cvvError').textContent = 'CVV must be 3-4 digits';
            isValid = false;
        } else {
            document.getElementById('cvvError').textContent = '';
        }
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});