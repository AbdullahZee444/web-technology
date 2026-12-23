
let playerScore = 0;
let computerScore = 0;

function getComputerChoice() {
    let choices = ["Rock", "Paper", "Scissors"];
    return choices[Math.floor(Math.random() * 3)];
}
function determineWinner(player, computer) {
    if (player == computer)
        return "Tie";
    else if (player == "Rock" && computer == "Scissors")
        return "Player";
    else if (player == "Paper" && computer == "Rock")
        return "Player";
    else if (player == "Scissors" && computer == "Paper")
        return "Player";
    else
        return "Computer";
}
function playRound() {
    let player = prompt("Enter Rock, Paper, or Scissors");
    let computer = getComputerChoice();

    alert("Computer chose: " + computer);

    let winner = determineWinner(player, computer);

    if (winner == "Player") {
        playerScore++;
        alert("You win!");
    }
    else if (winner == "Computer") {
        computerScore++;
        alert("Computer wins!");
    }
    else {
        alert("It's a Tie!");
    }
}
function playMatch() {
    while (playerScore < 2 && computerScore < 2) {
        playRound();
    }

    if (playerScore == 2)
        alert("You won!");
    else
        alert("Computer won!");
}

playMatch();
