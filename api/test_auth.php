<html>
<head>
    <title>Test Auth API</title>
    <script>
        const API_BASE = 'http://localhost:80/auth';
        
        async function testApi(endpoint, method = 'GET', data = null) {
            try {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    credentials: 'include' // важно для сессий
                };
                
                if (data) {
                    options.body = JSON.stringify(data);
                }
                
                const response = await fetch(`${API_BASE}/${endpoint}`, options);
                const result = await response.json();
                
                console.log(`${method} ${endpoint}:`, result);
                alert(JSON.stringify(result, null, 2));
                
                return result;
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            }
        }
        
        // Пример использования:
        // testApi('register.php', 'POST', {
        //     first_name: 'Иван',
        //     last_name: 'Иванов',
        //     email: 'ivan@test.com',
        //     password: '123456'
        // });
        
        testApi('login.php', 'POST', {
            email: 'ivan@test.com',
            password: '123456'
        });
        
        // testApi('me.php');
        
        // testApi('logout.php', 'POST');
    </script>
</head>
<body>
    <h1>Test Auth API</h1>
    <p>Открой консоль разработчика (F12) и используй функции testApi()</p>
</body>
</html>