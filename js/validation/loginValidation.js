let loginRegexEmail = /^[A-Za-z\.0-9]{1,}@[A-Za-z]{1,}[.]{1}[A-Za-z.]{2,10}$/

let loginEmail = document.getElementById('loginEmail')
let loginEmailError = document.getElementById('loginEmailError')
loginEmail.addEventListener("keyup", () => {
    if (loginEmail.value == "") {
        loginEmailError.innerHTML = "** Enter Email ! **"
    } else if (!loginRegexEmail.test(loginEmail.value)) {
        loginEmailError.innerHTML = "** Enter Valid Email ! **"
    } else {
        loginEmailError.innerHTML = "&nbsp;"
    }
})

let loginPassword = document.getElementById('loginPassword')
let loginPasswordError = document.getElementById('loginPasswordError')
loginPassword.addEventListener("keyup", () => {
    if (loginPassword.value == "") {
        loginPasswordError.innerHTML = "** Enter Password ! **"
    } else {
        loginPasswordError.innerHTML = "&nbsp;"
    }
})

function validateLogin() {
    if (loginEmail.value == "") {
        loginEmailError.innerHTML = "** Enter Email ! **"
    }
    if (loginPassword.value == "") {
        loginPasswordError.innerHTML = "** Enter Password ! **"
    }

    if (loginEmailError.innerHTML == "&nbsp;" && loginPasswordError.innerHTML == "&nbsp;") {
        return true;
    } else {
        return false
    }
}