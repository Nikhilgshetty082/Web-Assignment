function validateForm() {
    let phone = document.forms[0].phone.value;

    if (phone.length < 10) {
        alert("Mobile number must be at least 10 digits");
        return false;
    }

    return true; // allow PHP submit
}
