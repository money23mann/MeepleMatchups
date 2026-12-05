
const loginView = document.querySelector("#login-view");
const dashboardView = document.querySelector("#dashboard-view");
const findView = document.querySelector("#find-view");

let currentView = "login"; //either "login", "dashboard", or "find"
let currentMemberId = null;

const views = [loginView, dashboardView, findView];

function render() {
    for(const view of views) {
        view.hidden = true;
    }
    const selectedView = document.querySelector(`#${currentView}-view`);
    selectedView.hidden = false;

    renderMember();
    renderWishlist();
    renderFind();
}

function showView(viewName) {
    currentView = viewName;
    render();
}

function cacheKey() {
    return `wishlist:${currentMemberId}`;
}




/* ==========================================================================
   DASHBOARD: Hitting the APIs to fetch the data needed to render dashboard
   ========================================================================== */

let member = null;
let wishlist = null;

function fetchMember() {
    fetch(`/api/member?id=${currentMemberId}`)
        .then((response) => {
            return response.json();
        })
        .then((data) => {
            if (data.error !== undefined) {
                console.log(`Member error: ${data.error}`);
                return;
            }
            member = data;
            render();
        })
        .catch((error) => {
            console.log(`Error: ${error}`);
        });
}

async function fetchWishlist() {
    try {
        const saved = localStorage.getItem(cacheKey());

        // Cache hit
        if(saved !== null) {
            wishlist = JSON.parse(saved);
            render();
            return;
        }

        // If cache miss, hit the API
        const response = await fetch(`/api/wishlist?member_id=${currentMemberId}`);

        if(!response.ok) {
            console.log("Request for wishlist failed.");
            return;
        }

        const data = await response.json();
        wishlist = data;
        localStorage.setItem(cacheKey(), JSON.stringify(wishlist));
        render();

    } catch(error) {
        console.log(`Error: ${error}`);
    }
}






/* ================================================================================
   DASHBOARD: Using data received from member and wishlist APIs to render dashboard
   ================================================================================ */

const memberName = document.querySelector("#member-name");
const memberPlan = document.querySelector("#member-plan");
const memberEmail = document.querySelector("#member-email");
const memberCell = document.querySelector("#member-cell");
const memberVenuesList = document.querySelector("#member-venues");

function renderMember() {

    if (member === null) {
        memberName.textContent = "";
        memberEmail.textContent = "";
        memberCell.textContent = "";
        memberPlan.textContent = "";
        memberPlan.classList.remove("badge-premium");
        memberVenuesList.replaceChildren();
        return;
    }

    memberName.textContent = member.name;
    memberEmail.textContent = member.email;

    if (member.cell === null) {
        memberCell.textContent = "Not provided";
    } else {
        memberCell.textContent = member.cell;
    }

    if (member.plan === "premium") {
        memberPlan.textContent = "Premium";
        memberPlan.classList.add("badge-premium");
    } else {
        memberPlan.textContent = "Standard";
        memberPlan.classList.remove("badge-premium");
    }

    memberVenuesList.replaceChildren();

    if (member.preferred_venues.length === 0) {
        const li = document.createElement("li");
        li.textContent = "No preferred venues";
        memberVenuesList.append(li);

    } else {
        for (const venue of member.preferred_venues) {
            const li = document.createElement("li");
            li.textContent = venue.name;
            memberVenuesList.append(li);
        }
    }

}


const wishlistList = document.querySelector("#wishlist");
const wishlistEmptyMessage = document.querySelector("#wishlist-empty");
const gameTemplate = document.querySelector("#game-template");

function renderWishlist() {

    wishlistList.replaceChildren();

    if (wishlist === null) {
        wishlistEmptyMessage.hidden = true;
        return;
    }

    if(wishlist.length !== 0) {
        wishlistEmptyMessage.hidden = true;
    } else {
        wishlistEmptyMessage.hidden = false;
    }

    for (const game of wishlist) {
        const fragment = gameTemplate.content.cloneNode(true);
        const li = fragment.querySelector("li");

        li.querySelector(".game-name").textContent = game.title;
        li.querySelector(".game-time").textContent = `${game.play_time_minutes} min`;

        if (game.min_players === game.max_players) {
            li.querySelector(".game-players").textContent = `${game.min_players} players`;
        } else {
            li.querySelector(".game-players").textContent = `${game.min_players}-${game.max_players} players`;
        }

        const venuesLine = li.querySelector(".game-venues");
        
        if (game.venues.length === 0) {
            venuesLine.textContent = "Not featured at any of your preferred venues";
            venuesLine.classList.add("not-featured");
        } else {
            let text = "";

            for (const venue of game.venues) {
                
                if(text.trim().length === 0) {
                    text = text + venue.name;
                } else {
                    text = text + ", " + venue.name;
                }

            }
            venuesLine.textContent = `Featured at: ${text}`;
        }

        for (const button of li.querySelectorAll("button")) {
            button.dataset.gameId = game.id;
        }

        wishlistList.append(li);
    }
}







/* ==========================================================================
   DASHBOARD: "Add a game" functionality with game search box
   ========================================================================== */

const gameSearch = document.querySelector("#game-search");
const suggestionList = document.querySelector("#suggestions");
const addMessage = document.querySelector("#add-message");
const suggestionTemplate = document.querySelector("#suggestion-template");

function renderSuggestions(games, query) {
    suggestionList.replaceChildren();

    if(games.length === 0) {
        suggestionList.hidden = true;
        showAddMessage(`No games start with "${query}".`, "none");
        return;
    }

    clearAddMessage();
    suggestionList.hidden = false;

    for(const game of games) {
        const fragment = suggestionTemplate.content.cloneNode(true);
        const button = fragment.querySelector("button");
        button.textContent = game.title;
        button.dataset.gameId = game.id;
        suggestionList.append(fragment);
    }
}

async function searchForGame(query) {
    try {
        const response = await fetch(`/api/games?search=${query}`);
        if(!response.ok) {
            return;
        }
        
        const games = await response.json();
        if(query !== gameSearch.value.trim()) {
            return;
        }
        renderSuggestions(games, query);
    } catch(error) {
        console.log(`Error: ${error}`);
    }
}

function removeSuggestions() {
    suggestionList.replaceChildren();
    suggestionList.hidden = true;

    clearAddMessage();
}

gameSearch.addEventListener("input", () => {
    const query = gameSearch.value.trim();
    if(query.length < 3) {
        removeSuggestions();
        return;
    }
    searchForGame(query);
});


suggestionList.addEventListener("click", (event) => {
    const button = event.target.closest("button");
    if(button === null) {
        return;
    }
    addGame(Number(button.dataset.gameId));
});

async function addGame(gameId) {
    
    if(wishlist === null) {
        return;
    }

    clearAddMessage();

    try{
        const response = await fetch("/api/wishlist", {
            method: "POST",
            headers: { "Content-Type":"application/json" },
            body: JSON.stringify( {member_id: currentMemberId, game_id: gameId} ),
        });

        const data = await response.json();

        if(!response.ok) {
            showAddMessage(data.error, "error");
            return;
        }

        wishlist.push(data);
        localStorage.setItem(cacheKey(), JSON.stringify(wishlist));
        gameSearch.value = "";
        removeSuggestions();
        showAddMessage(`Added ${data.title}.`, "success");
        render();

    } catch(error) {
        console.log(`Error: ${error}`);
        showAddMessage("Something went wrong. Failed to addd game.", "error");
    }
}

function showAddMessage(message, typeOfMessage) {
    // typeOfMessage will either be "success", "error", or "none"
    addMessage.textContent = message;
    addMessage.classList.remove("success");
    addMessage.classList.remove("error");
    if(typeOfMessage !== "none") {
        addMessage.classList.add(typeOfMessage);
    }
    addMessage.hidden = false;
}

function clearAddMessage() {
    addMessage.textContent = "";
    addMessage.classList.remove("success");
    addMessage.classList.remove("error");
    addMessage.hidden = true;
}











/* ==========================================================================
   DASHBOARD: "Remove a game" functionality
   ========================================================================== */

async function dropGame(gameId) {
    try {
        const url = `/api/wishlist/${gameId}?member_id=${currentMemberId}`;
        const response = await fetch(url, {
            method: "DELETE"
        });
        
        if(!response.ok) {
            showAddMessage("Failed to remove game.", "error");
            return;
        }
        
        const gameBeingRemoved = wishlist.find((game) => game.id === gameId);
        wishlist = wishlist.filter((game) => game.id !== gameId);
        localStorage.setItem(cacheKey(), JSON.stringify(wishlist));
        showAddMessage(`${gameBeingRemoved.title} was removed.`, "success");
        render();

    } catch(error) {
        console.log(`Error: ${error}`);
        showAddMessage("Something went wrong. Failed to remove game.", "error");
    }
}


wishlistList.addEventListener("click", (event) => {
    const button = event.target.closest("button");

    if(button === null) {
        return;
    }

    const gameId = Number(button.dataset.gameId);
    const typeOfAction = button.dataset.action;

    if(typeOfAction === "remove") {
        dropGame(gameId);
    } else if(typeOfAction === "find") {
        fetchPlayersForTargetGame(gameId);
    }
});








/* ==============================================================================
   FIND A PLAYER: Hitting API to fetch data needed to render "find a plauer" page
   ============================================================================== */

const gameTitle = document.querySelector("#find-game-title");
const noConnectionsMessage = document.querySelector("#no-connections");
const noWantersMessage = document.querySelector("#no-wanters");
const playerList = document.querySelector("#player-list");
const findErrorMessage = document.querySelector("#find-error");
const playerTemplate = document.querySelector("#player-template");

let targetGame = null;
let matchedPlayers = null;

async function fetchPlayersForTargetGame(gameId) {
    targetGame = wishlist.find((game) => game.id === gameId);
    matchedPlayers = null;
    findErrorMessage.hidden = true;
    showView("find");

    try {

        const response = await fetch(`/api/players/${gameId}?member_id=${currentMemberId}`);

        if(!response.ok) {
            findErrorMessage.textContent = `Unable to find players for ${targetGame.title}. Please try again.`;
            findErrorMessage.hidden = false;
            return;
        }

        matchedPlayers = await response.json();
        render();

    } catch(error) {
        console.log(`Error: ${error}`);
        findErrorMessage.textContent = "Something went wrong. Please try again.";
        findErrorMessage.hidden = false;
    }
}




/* ==================================================================================
   FIND A PLAYER: Using data received from players API to render "find a player" page
   ================================================================================== */

function renderFind() {

    if(targetGame === null) {
        return;
    }

    gameTitle.textContent = targetGame.title;
    noConnectionsMessage.hidden = true;
    noWantersMessage.hidden = true;
    playerList.replaceChildren();

    if(matchedPlayers === null) {
        return;
    }

    if(matchedPlayers.connection_count === 0) {
        noConnectionsMessage.hidden = false;
        return;
    }

    if(matchedPlayers.players.length === 0) {
        noWantersMessage.textContent = `None of your connections have ${targetGame.title} on their wishlist.`;
        noWantersMessage.hidden = false;
        return;
    }

    for(const player of matchedPlayers.players) {
        const fragment = playerTemplate.content.cloneNode(true);
        const li = fragment.querySelector("li");

        const playerName = li.querySelector(".player-name");
        const playerEmail = li.querySelector(".player-email");
        const playerCell = li.querySelector(".player-cell");
        const playerContactMethod = li.querySelector(".player-contact");
        const playerPreferredVenues = li.querySelector(".player-venues");

        playerName.textContent = player.name;
        playerEmail.textContent = `Email: ${player.email}`;

        if(player.cell === null) {
            playerCell.textContent = "Cell: Not provided";
        } else {
            playerCell.textContent = `Cell: ${player.cell}`;
        }

        playerContactMethod.textContent = `Prefers: ${player.preferred_contact_method}`;
        
        if(player.preferred_venues.length === 0) {
            playerPreferredVenues.textContent = "No preferred venues";
        } else {
            let text = "";

            for(const venue of player.preferred_venues) {
                
                if(text.trim().length === 0) {
                    text = text + venue.name;
                } else {
                    text = text + ", " + venue.name;
                }

            }

            playerPreferredVenues.textContent = `Preferred Venues: ${text}`;
        }
        
        playerList.append(li);

    }

}







/* ==============================================================================
   LOG A PLAY: 
   ============================================================================== */

const logPlayButton = document.querySelector("#log-play-button");
const playDialog = document.querySelector("#play-dialog");
const playForm = document.querySelector("#play-form");
const playGame = document.querySelector("#play-game");
const playVenue = document.querySelector("#play-venue");
const playDate = document.querySelector("#play-date");
const playRowsList = document.querySelector("#play-rows");
const playRowTemplate = document.querySelector("#play-row-template")
const playError = document.querySelector("#play-error");
const addPlayerButton = document.querySelector("#add-player-button");
const cancelButton = document.querySelector("#cancel");

let playerChoices = [];

function fillOptionsIntoSelect(select, items) {
    select.replaceChildren();
    for(const item of items) {
        const option = document.createElement("option");
        option.value = item.id;
        option.textContent = item.name;
        select.append(option);
    }
}

function setPlayerChoices() {
    playerChoices = [];

    const otherPlayers = member.connections;

    playerChoices.push({id: Number(currentMemberId), name: member.name});

    for(const player of otherPlayers) {
        playerChoices.push({
            id: Number(player.id),
            name: player.name,
        });
    }
}

logPlayButton.addEventListener("click", () => {

    if(member === null || wishlist === null) {
        return;
    }
    
    if(wishlist.length === 0) {
        showAddMessage("You need a game in your wishlist to log a play.", "error");
        return;
    }

    if(member.preferred_venues.length === 0) {
        showAddMessage("You need at least one preferred venue to log a play.", "error");
        return;
    }

    const games = [];
    for(const game of wishlist) {
        games.push({
            id: game.id,
            name: game.title,
        });
    }

    fillOptionsIntoSelect(playGame, games); 
    
    const allVenues = member.preferred_venues
    fillOptionsIntoSelect(playVenue, allVenues);

    setPlayerChoices();

    // Start off with at least two players...
    // From there the user can add more player rows if they want
    addPlayerRow();
    addPlayerRow();

    playDialog.showModal();
});

function addPlayerRow() {
    const fragment = playRowTemplate.content.cloneNode(true);
    const li = fragment.querySelector("li");
    const playPlayer = li.querySelector(".play-player");

    fillOptionsIntoSelect(playPlayer, playerChoices);

    playRowsList.append(li);
}

addPlayerButton.addEventListener("click", () => {
    addPlayerRow();
});

playRowsList.addEventListener("click", (event) => {
    const button = event.target.closest("button");
    if(button === null) {
        return;
    }
    const li = event.target.closest("li");
    li.remove();
});

cancelButton.addEventListener("click", () => {
    playDialog.close();
});

playDialog.addEventListener("close", () => {
    playForm.reset();
    playRowsList.replaceChildren();
    playError.textContent = "";
    playError.hidden = true;
});

function showPlayError(message) {
    playError.textContent = message;
    playError.hidden = false;
}

playForm.addEventListener("submit", (event) => {
    event.preventDefault();
    savePlay();
});

async function savePlay() {
    playError.textContent = "";
    playError.hidden = true;

    try {
        const players = [];
        const numOfPlayerRows = playRowsList.querySelectorAll(".play-row");
        for(const row of numOfPlayerRows) {
            players.push({
                member_id: Number(row.querySelector(".play-player").value),
                score: Number(row.querySelector(".play-score").value),
            });
        }

        const play = {
            member_id: Number(currentMemberId),
            game_id: Number(playGame.value),
            venue_id: Number(playVenue.value),
            played_on: playDate.value,
            players: players,
        };

        const response = await fetch("/api/plays", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(play),
        })

        const data = await response.json();

        if(!response.ok) {
            showPlayError(data.error);
            return;
        }

        const scores = [];
        for(const player of players) {
            scores.push(player.score);
        }

        let highestScore = 0;
        for(const score of scores) {
            if(score >= highestScore) {
                highestScore = score;
            }
        }

        const playersWithHighestScore = players.filter((player) => player.score === highestScore);

        playDialog.close();

        let winnerText = "";
        for(const player of playersWithHighestScore) {
            const winner = playerChoices.find((person) => person.id === player.member_id);

            if(winnerText === "") {
                winnerText = winner.name;
            } else {
                winnerText = winnerText + " and " + winner.name;
            }
        }

        showAddMessage(`Play saved. Winner: ${winnerText}.`, "success");

    } catch(error) {
        console.log(`Error: ${error}`);
        showPlayError("Something went wrong. Please try again.");
    }
}









/* ==========================================================================
   LOG-IN
   ========================================================================== */
   
const logoutButton = document.querySelector("#logout-button");
const backButton = document.querySelector("#back-button");

const loginForm = document.querySelector("#login-form");
const loginLabel = document.querySelector("#login-label");
const loginValue = document.querySelector("#login-value");
const loginError = document.querySelector("#login-error");
const logInRadioButtons = document.querySelectorAll(".choice input");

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
        showView("dashboard");
        fetchMember();
        fetchWishlist();
        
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
    localStorage.removeItem(cacheKey());
    currentMemberId = null;
    member = null;
    wishlist = null;
    targetGame = null;
    matchedPlayers = null;
    loginForm.reset();
    updateLoginLabel();
    clearLoginError();
    gameSearch.value = "";
    removeSuggestions();
    showView("login");
});

backButton.addEventListener("click", () => {
    showView("dashboard");
});

render();