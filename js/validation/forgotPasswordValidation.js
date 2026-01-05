let emailRegex = /^[A-Za-z\.0-9]{1,}@[A-Za-z]{1,}[.]{1}[A-Za-z.]{2,10}$/

let answer = document.getElementById('answer')
let answerError = document.getElementById('answerError')
answerError.classList.add('text-danger');
answerError.classList.remove('text-success');
answer.addEventListener("keyup", () => {
    if (answer.value == "") {
        answerError.classList.add('text-danger');
        answerError.classList.remove('text-success');
        answerError.innerHTML = "** Enter Answer ! **"
    } else {
        answerError.innerHTML = "&nbsp;"
    }
})

let email = document.getElementById('newEmail')
email.value = ""
let emailError = document.getElementById('newEmailError')
email.addEventListener("keyup", ()=>{
    if (email.value == "") {
        emailError.innerHTML = "** Enter Email ! **"
    } else if(!emailRegex.test(email.value)) {
        emailError.innerHTML = "** Enter a Valid Email ! **"
    } else {
        emailError.innerHTML = "&nbsp;"
    }
})

let newPassword = document.getElementById('newPassword')
newPassword.value = ""
let newPasswordError = document.getElementById('newPasswordError')
newPassword.addEventListener("keyup", () => {
    if (newPassword.value == "") {
        newPasswordError.innerHTML = "** Enter New Password ! **"
    } else {
        newPasswordError.innerHTML = "&nbsp;"
    }
})

let confirmPassword = document.getElementById('confirmPassword')
confirmPassword.value = ""
let confirmPasswordError = document.getElementById('confirmPasswordError')
confirmPassword.addEventListener("keyup", () => {
    if (confirmPassword.value == "") {
        confirmPasswordError.innerHTML = "** Enter Password Again ! **"
    } else if (newPassword.value != "" && newPassword.value != confirmPassword.value) {
        confirmPasswordError.innerHTML = "** Password Not Matched ! **"
    } else {
        confirmPasswordError.innerHTML = "&nbsp;"
    }
})

let changePasswordSubmit = document.getElementById('changePasswordSubmit')

function checkRecovery() {
    if (answer.value == "") {
        answerError.classList.add('text-danger');
        answerError.classList.remove('text-success');
        answerError.innerHTML = "** Enter Answer ! **"
    }

    let hiddenAnswer = document.getElementById('hiddenAnswer')
    if (answerError.innerHTML == "&nbsp;") {
        if (answer.value == hiddenAnswer.value) {
            answerError.classList.remove('text-danger')
            answerError.classList.add('text-success')
            answerError.innerHTML = "Recovery Answer Accepted!"

            email.classList.remove('disabled')
            newPassword.classList.remove('disabled')
            confirmPassword.classList.remove('disabled')
            changePasswordSubmit.classList.remove('disabled')
        } else {
            answerError.classList.remove('text-success')
            answerError.classList.add('text-danger')
            answerError.innerHTML = "Incorrect Recovery Answer!"

            email.classList.add('disabled')
            newPassword.classList.add('disabled')
            confirmPassword.classList.add('disabled')
            changePasswordSubmit.classList.add('disabled')
        }
    }
}

function validateChangePassword() {
    if (email.value == "") {
        emailError.innerHTML = "** Enter Email ! **"
    }

    if (newPassword.value == "") {
        newPasswordError.innerHTML = "** Enter New Password ! **"
    }
    if (confirmPassword.value == "") {
        confirmPasswordError.innerHTML = "** Enter Password Again ! **"
    }

    if (emailError.innerHTML == "&nbsp;" && newPasswordError.innerHTML == "&nbsp;" && confirmPasswordError.innerHTML == "&nbsp;") {
        return true
    } else {
        return false
    }
}