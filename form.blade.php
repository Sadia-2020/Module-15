<!DOCTYPE html>
<html>
<body>

<h1>Contact Form</h1>

<form method="POST" action="/submit">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="message" placeholder="Message" required></textarea><br><br>
    <button type="submit">Send</button>
</form>

</body>
</html>