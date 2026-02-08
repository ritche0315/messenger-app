<!DOCTYPE html>
<html>
<head>
    <title>Octane Messaging</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Messaging App</h1>
    <div id="notification-area" style="border: 1px solid #ccc; padding: 20px;">
        Walang bagong message...
    </div>

    <script type="module">
        // Makinig sa 'inbox' channel
        Echo.channel('inbox')
           .listen('NewMessageNotification', (e) => {
                console.log('Full Event Data:', e); // Silipin ito sa Browser Console!

                // Subukan ang mga variant na ito:
                const messageText = e.message ? e.message.content : e.content; 
                
                const area = document.getElementById('notification-area');
                if (messageText) {
                    area.innerHTML = `🔔 <b>BAGO!</b>: ${messageText}`;
                    area.style.backgroundColor = '#ffffcc';
                } else {
                    // Kung hindi pa rin lumalabas, baka 'message' ay nasa loob pa ng 'data'
                    area.innerHTML = `🔔 <b>BAGO!</b>: ${e.data ? e.data.content : 'Message received but check console'}`;
                }
            });
    </script>
</body>
</html>