<html>
<body>

<form action="/test/welcome.php" target="_blank" method="POST">
<input type="text" name="name" placeholder="Enter your name"><br>
<input type="text" name="email" placeholder="Enter your email"><br>
<input type="password" name="password" placeholder="Enter your password"><br>
<input type="checkbox" name="skills[]" value="php"><spam>PHP</spam><br>
<input type="checkbox" name="skills[]" value="java"><spam>JAVA</spam><br>
<input type="checkbox" name="skills[]" value="cpp"><spam>CPP</spam><br>
<input type="checkbox" name="gender" value="male"><spam>Male</spam><br>
<input type="checkbox" name="gender" value="female"><spam>Female</spam><br>
<select name="city">
    <option>Select your City</option>
    <option value="noida">Noida</option>
    <option value="dehli">Delhi</option>
    <option value="gurgaon">Gurgaon</option>
</select><br><br>
<textarea name="bio"></textarea>
<button>Sign Up</button>
</form>

</body>
</html>
