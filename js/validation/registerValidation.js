let registerRegexNum = /\d/
let registerRegexEmail = /^[A-Za-z\.0-9]{1,}@[A-Za-z]{1,}[.]{1}[A-Za-z.]{2,10}$/

let registerName = document.getElementById('registerName')
let registerNameError = document.getElementById('registerNameError')
registerName.addEventListener("keyup", () => {
    if (registerName.value == "") {
        registerNameError.innerHTML = "** Enter Name ! **"
    } else if (registerRegexNum.test(registerName.value)) {
        registerNameError.innerHTML = "** Name cannot be in digits ! **"
    } else {
        registerNameError.innerHTML = "&nbsp;"
    }
})

let registerEmail = document.getElementById('registerEmail')
let registerEmailError = document.getElementById('registerEmailError')
registerEmail.addEventListener("keyup", () => {
    if (registerEmail.value == "") {
        registerEmailError.innerHTML = "** Enter Email ! **"
    } else if (!registerRegexEmail.test(registerEmail.value)) {
        registerEmailError.innerHTML = "** Enter Valid Email ! **"
    } else {
        registerEmailError.innerHTML = "&nbsp;"
    }
})

let registerPassword = document.getElementById('registerPassword')
let registerPasswordError = document.getElementById('registerPasswordError')
registerPassword.addEventListener("keyup", () => {
    if (registerPassword.value == "") {
        registerPasswordError.innerHTML = "** Enter Password ! **"
    } else {
        registerPasswordError.innerHTML = "&nbsp;"
    }
})

let registerConfirmPassword = document.getElementById('registerConfirmPassword')
let registerConfirmPasswordError = document.getElementById('registerConfirmPasswordError')
registerConfirmPassword.addEventListener("keyup", () => {
    if (registerConfirmPassword.value == "") {
        registerConfirmPasswordError.innerHTML = "** Enter Password Again ! **"
    } else if (registerPassword.value != "" && registerPassword.value != registerConfirmPassword.value) {
        registerConfirmPasswordError.innerHTML = "** Password Not Matched ! **"
    } else {
        registerConfirmPasswordError.innerHTML = "&nbsp;"
    }
})

let registerRecovery = document.getElementById('registerRecovery')
let registerRecoveryError = document.getElementById('registerRecoveryError')
registerRecovery.addEventListener("keyup", () => {
    if (registerRecovery.value == "") {
        registerRecoveryError.innerHTML = "** Enter Recovery Answer ! **"
    } else {
        registerRecoveryError.innerHTML = "&nbsp;"
    }
})


function validateRegister() {
    if (registerName.value == "") {
        registerNameError.innerHTML = "** Enter Name ! **"
    }
    if (registerEmail.value == "") {
        registerEmailError.innerHTML = "** Enter Email ! **"
    }
    if (registerPassword.value == "") {
        registerPasswordError.innerHTML = "** Enter Password ! **"
    }
    if (registerConfirmPassword.value == "") {
        registerConfirmPasswordError.innerHTML = "** Enter Password Again ! **"
    }
    if (registerRecovery.value == "") {
        registerRecoveryError.innerHTML = "** Enter Recovery Answer ! **"
    }

    if (registerNameError.innerHTML == "&nbsp;" && registerEmailError.innerHTML == "&nbsp;" && registerPasswordError.innerHTML == "&nbsp;" && registerConfirmPasswordError.innerHTML == "&nbsp;" && registerRecoveryError.innerHTML == "&nbsp;") {
        return true;
    } else {
        return false
    }
}