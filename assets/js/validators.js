function validateRegisterForm() {
    let status = true;
    const username = document.querySelector('#input_username').value;
    const forename = document.querySelector('#input_forename').value;
    const surname  = document.querySelector('#input_surname').value;
    const password_1  = document.querySelector('#input_password_1').value;
    const password_2  = document.querySelector('#input_password_2').value; 

    document.querySelector('#username-error-message').classList.add('d-none');
    document.querySelector('#forename-error-message').classList.add('d-none'); 
    document.querySelector('#surname-error-message').classList.add('d-none');
    document.querySelector('#password_1-error-message').classList.add('d-none');
    document.querySelector('#password_2-error-message').classList.add('d-none');
    

    if(!username.match(/.*[^\s]{3,}.*/)){
        document.querySelector('#username-error-message').innerHTML = "Username mora da ima minimum 3 karatera"
        document.querySelector('#username-error-message').classList.remove('d-none'); 

        status = false;

    } 
    if(!forename.match(/.*[^\s]{2,}.*/)){
        document.querySelector('#forename-error-message').innerHTML = "forename mora da ima minimum 2 karatera"
        document.querySelector('#forename-error-message').classList.remove('d-none'); 

        status = false;

    } 

    if(!surname.match(/.*[^\s]{2,}.*/)){
        document.querySelector('#surname-error-message').innerHTML = "surname mora da ima minimum 2 karatera"
        document.querySelector('#surname-error-message').classList.remove('d-none'); 

        status = false;

} 

    if(password_1 < 12) {

        document.querySelector('#password_1-error-message').innerHTML = "password_1 mora da ima minimum 12 karatera"
        document.querySelector('#password_1-error-message').classList.remove('d-none'); 

        status = false;

    } 
    if(password_2 < 12) {

        document.querySelector('#password_2 -error-message').innerHTML = "password_2  mora da ima minimum 12 karatera"
        document.querySelector('#password_2 -error-message').classList.remove('d-none'); 

        status = false;

    }   
    return status;
}

function validateLoginForm() {
    let status = true;
    const username = document.querySelector('#input_username').value;
    const password  = document.querySelector('#input_password').value;  

    document.querySelector('#username-error-message').classList.add('d-none');
    document.querySelector('#password-error-message').classList.add('d-none'); 


    if(!username.match(/.*[^\s]{3,}.*/)){
        document.querySelector('#username-error-message').innerHTML = "Username mora da ima minimum 3 karatera"
        document.querySelector('#username-error-message').classList.remove('d-none'); 

        status = false; 
    } 

    if(password < 12) {

        document.querySelector('#password-error-message').innerHTML = "password mora da ima minimum 12 karatera"
        document.querySelector('#password-error-message').classList.remove('d-none'); 

        status = false;

    }  
    
    return status;

}


function validateCategoryForm() { 
    let status = true; 

    const categoryName = document.querySelector('#name').value;

    document.querySelector('#name-error-message').classList.add('d-none');

    if(!categoryName.match(/.*[^\s]{3,}.*/)){
        document.querySelector('#name-error-message').innerHTML = "Naziv kategorije mora da ima minimum 3 karatera"
        document.querySelector('#name-error-message').classList.remove('d-none'); 

        status = false; 
    }  

    return status;

}



