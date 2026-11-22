
const loginView = document.querySelector("#login-view");
const dashboardView = document.querySelector("#dashboard-view");
const findView = document.querySelector("#find-view");

const logoutButton = document.querySelector("#logout-button");
const backButton = document.querySelector("#back-button");

const loginForm = document.querySelector("#login-form");
const loginLabel = document.querySelector("#login-label");
const loginValue = document.querySelector("#login-value");
const loginError = document.querySelector("#login-error");
const logInRadioButtons = document.querySelectorAll(".choice input");

let currentView = "login"; //either "login", "dashboard", or "find"
let currentMemberId = null;
let member = null;

const views = [loginView, dashboardView, findView];
function render() {
    for(const view of views) {
        view.hidden = true;
    }
    const selectedView = document.querySelector(`#${currentView}-view`);
    selectedView.hidden = false;
}

function view(viewName) {
    currentView = viewName;
    render();
}

function updateLoginLabel() {
    const picked = document.querySelector('input[name="method"]:checked');
    if(picked.value === "cell") {
        loginLabel.textContent = "Cell Number";
        loginValue.placeholder = "123-456-7890";
    } else {
        loginLabel.textContent = "Email";
        loginValue.placeholder = "name@example.com";
    }
}

function showLoginError(message) {
    loginError.textContent = message;
    loginError.hidden = false;
}

function clearLoginError() {
    loginError.textContent = "";
    loginError.hidden = true;
}

for(const button of logInRadioButtons) {
    button.addEventListener("click", () => {
        loginValue.value = "";
        clearLoginError();
        updateLoginLabel();
    });
}

// Using async/wait
async function logIn(value) {

    const picked = document.querySelector('input[name="method"]:checked');
    const methodOfLogin = picked.value;
    
    if(value === '') {
        showLoginError("Please log in by entering your email or cell number.");
        return;
    }

    let body = {};
    if(methodOfLogin === "email") {
        body = { email: value };
    } else if (methodOfLogin === "cell") {
        body = { cell: value };
    }

    try {
        const response = await fetch("/api/login", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(body),
        });

        const data = await response.json();
        
        if(!response.ok) {
            showLoginError(data.error);
            return;
        }

        currentMemberId = data.id;
        loginValue.value = "";
        view("dashboard");
        console.log(`Logged in: ${currentMemberId}`);
        
    } catch(error){
        showLoginError("Something went wrong. Please try again.")
        console.log(`Error: ${error}`);
    }

}

loginForm.addEventListener("submit", (event) => {
    event.preventDefault();
    clearLoginError();
    logIn(loginValue.value.trim());
});

logoutButton.addEventListener("click", () => {
    currentMemberId = null;
    member = null;
    loginForm.reset();
    updateLoginLabel();
    clearLoginError();
    view("login");
});

backButton.addEventListener("click", () => {
    view("dashboard");
});

render();