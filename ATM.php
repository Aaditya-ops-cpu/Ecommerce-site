<?php
session_start();
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 1000;
}
if (isset($_SESSION['message'])) {
    echo "<p>" . $_SESSION['message'] . "</p>";
    unset($_SESSION['message']);
}
?>
<head>
<div>
<h1>ATM</h1>
<img src = "images/ATM.png" class="a2"><div1 style = "flex-grow:1"></div1>
<p id = "a1">Current Balance: $<?php echo $_SESSION['balance']; ?></p></div>
<style>
    head{
        background-color: yellowgreen;
    }
    div{
        background-color: yellowgreen;
        opacity:0.92;
        padding:3px;
        display: flex;
        color:white;
        border: solid orange;
    }
    body{
        background-color: lightblue;
        opacity:0.8;
        margin:0;
        padding:0;
        background-image:url("images/ATM_background.jpg");
    }
    form{
        border: solid;
        margin:0;
        padding:0;
        background-color: yellow;
        text-align: center;
        padding:5px;
        border-color: red;
        font-style: italic;
        color:brown;
    }
    .submit:hover{
        background-color: greenyellow;
    }
    .a2{
        height:100px;
        width:100px;
    }
</style>
</head>
<body>
<form action="process.php" method="post">
    <h3>Make a Transaction</h3>
    <input type="radio" name="action" value="balance" checked> Check Balance<br>
    <input type="radio" name="action" value="withdraw"> Withdraw<br>
    <input type="radio" name="action" value="deposit"> Deposit<br>
    <p>Amount: <input type="number" name="amount" min="0" step="0.001"></p>
    <input type="submit" value="Submit" class="submit">
</form>
</body>