function toggleCardDetails() {
    const idealSelect = document.getElementById('ideal');
    const cardDetails = document.querySelectorAll('#cardname, #cardnum, #expiry, #cvc');

    if (idealSelect.value !== "") {
        // If iDEAL is selected, make card details not required
        cardDetails.forEach(input => {
            input.required = false;
            input.disabled = true;
        });
    } else {
        // If iDEAL is not selected, make card details required
        cardDetails.forEach(input => {
            input.required = true;
            input.disabled = false;
        });
    }
}

// Attach the event listener to the iDEAL select element
document.addEventListener('DOMContentLoaded', function () {
    const idealSelect = document.getElementById('ideal');
    idealSelect.addEventListener('change', toggleCardDetails);

    // Initialize the state on page load
    toggleCardDetails();
});