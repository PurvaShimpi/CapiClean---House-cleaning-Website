let quoteRegexNum = /\d/
let quoteRegexEmail = /^[A-Za-z\.0-9]{1,}@[A-Za-z]{1,}[.]{1}[A-Za-z.]{2,10}$/

let quoteName = document.getElementById('quoteName')
let quoteNameError = document.getElementById('quoteNameError')
quoteName.addEventListener("keyup", () => {
    if (quoteName.value == "") {
        quoteNameError.innerHTML = "** Enter First Name ! **"
    } else if (quoteRegexNum.test(quoteName.value)) {
        quoteNameError.innerHTML = "** Name cannot be in digits ! **"
    } else {
        quoteNameError.innerHTML = "&nbsp;"
    }
})

let quoteEmail = document.getElementById('quoteEmail')
let quoteEmailError = document.getElementById('quoteEmailError')
quoteEmail.addEventListener("keyup", () => {
    if (quoteEmail.value == "") {
        quoteEmailError.innerHTML = "** Enter Email ! **"
    } else if (!quoteRegexEmail.test(quoteEmail.value)) {
        quoteEmailError.innerHTML = "** Enter a valid email ! **"
    } else {
        quoteEmailError.innerHTML = "&nbsp;"
    }
})

let quoteQuerySubject = document.getElementById('quoteQuerySubject')
let quoteQuerySubjectError = document.getElementById('quoteQuerySubjectError')
quoteQuerySubject.addEventListener("keyup", () => {
    if (quoteQuerySubject.value == "") {
        quoteQuerySubjectError.innerHTML = "** Enter Subject ! **"
    } else {
        quoteQuerySubjectError.innerHTML = "&nbsp;"
    }
})

let quoteQueryMessage = document.getElementById('quoteQueryMessage')
let quoteQueryMessageError = document.getElementById('quoteQueryMessageError')
quoteQueryMessage.addEventListener("keyup", () => {
    if (quoteQueryMessage.value == "") {
        quoteQueryMessageError.innerHTML = "** Enter Message ! **"
    } else {
        quoteQueryMessageError.innerHTML = "&nbsp;"
    }
})

function validateQuote() {
    if (quoteName.value == "") {
        quoteNameError.innerHTML = "** Enter First Name ! **"
    }
    if (quoteEmail.value == "") {
        quoteEmailError.innerHTML = "** Enter Email ! **"
    }
    if (quoteQuerySubject.value == "") {
        quoteQuerySubjectError.innerHTML = "** Enter Subject ! **"
    }
    if (quoteQueryMessage.value == "") {
        quoteQueryMessageError.innerHTML = "** Enter Message ! **"
    }

    if (quoteNameError.innerHTML == "&nbsp;" && quoteEmailError.innerHTML == "&nbsp;" && quoteQuerySubjectError.innerHTML == "&nbsp;" && quoteQueryMessageError.innerHTML == "&nbsp;") {
        return true
    } else {
        return false
    }
}