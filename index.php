
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPMailer Email Sender</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Send an Email</h2>

    <form action="send_email.php" method="POST">

        <label>Recipient Email</label>
        <input
            type="email"
            name="recipient"
            placeholder="recipient@gmail.com"
            required
        >

        <label>Subject</label>
        <input
            type="text"
            name="subject"
            placeholder="Enter email subject"
            required
        >

        <label>Message</label>
        <textarea
            name="message"
            placeholder="Write your message here..."
            required
        ></textarea>

        <button type="submit">Send Email</button>

    </form>

</div>

</body>
</html>
