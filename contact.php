<!-- ✅ contact.php -->
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>اتصل بنا</title>
  <link rel="stylesheet" href="style.css"> <!-- لو عندك ملف CSS -->
</head>
<body>

  <?php include 'navbar.php'; ?>

  <main>
    <h1>اتصل بنا</h1>
    <p>نحن هنا للرد على استفساراتك. لا تتردد في التواصل معنا.</p>

    <!-- نموذج تواصل بسيط -->
    <form action="send_message.php" method="post">
      <label for="name">الاسم:</label><br>
      <input type="text" id="name" name="name" required><br><br>

      <label for="email">البريد الإلكتروني:</label><br>
      <input type="email" id="email" name="email" required><br><br>

      <label for="message">الرسالة:</label><br>
      <textarea id="message" name="message" rows="5" required></textarea><br><br>

      <button type="submit">إرسال</button>
    </form>
  </main>

</body>
</html>
