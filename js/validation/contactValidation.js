let contactRegexNum = /\d/
let contactRegexEmail = /^[A-Za-z\.0-9]{1,}@[A-Za-z]{1,}[.]{1}[A-Za-z.]{2,10}$/

let contactName = document.getElementById('contactName')
let contactNameError = document.getElementById('contactNameError')
contactName.addEventListener("keyup", () => {
    if (contactName.value == "") {
        contactNameError.innerHTML = "** Enter First Name ! **"
    } else if (contactRegexNum.test(contactName.value)) {
        contactNameError.innerHTML = "** Name cannot be in digits ! **"
    } else {
        contactNameError.innerHTML = "&nbsp;"
    }
})

let contactEmail = document.getElementById('contactEmail')
let contactEmailError = document.getElementById('contactEmailError')
contactEmail.addEventListener("keyup", () => {
    if (contactEmail.value == "") {
        contactEmailError.innerHTML = "** Enter Email ! **"
    } else if (!contactRegexEmail.test(contactEmail.value)) {
        contactEmailError.innerHTML = "** Enter a valid email ! **"
    } else {
        contactEmailError.innerHTML = "&nbsp;"
    }
})

let contactSubject = document.getElementById('contactSubject')
let contactSubjectError = document.getElementById('contactSubjectError')
contactSubject.addEventListener("keyup", () => {
    if (contactSubject.value == "") {
        contactSubjectError.innerHTML = "** Enter Subject ! **"
    } else {
        contactSubjectError.innerHTML = "&nbsp;"
    }
})

let contactMessage = document.getElementById('contactMessage')
let contactMessageError = document.getElementById('contactMessageError')
contactMessage.addEventListener("keyup", () => {
    if (contactMessage.value == "") {
        contactMessageError.innerHTML = "** Enter Message ! **"
    } else {
        contactMessageError.innerHTML = "&nbsp;"
    }
})

function validateContact() {
    if (contactName.value == "") {
        contactNameError.innerHTML = "** Enter First Name ! **"
    }
    if (contactEmail.value == "") {
        contactEmailError.innerHTML = "** Enter Email ! **"
    }
    if (contactSubject.value == "") {
        contactSubjectError.innerHTML = "** Enter Subject ! **"
    }
    if (contactMessage.value == "") {
        contactMessageError.innerHTML = "** Enter Message ! **"
    }

    if (contactNameError.innerHTML == "&nbsp;" && contactEmailError.innerHTML == "&nbsp;" && contactSubjectError.innerHTML == "&nbsp;" && contactMessageError.innerHTML == "&nbsp;") {
        return true
    } else {
        return false
    }
}