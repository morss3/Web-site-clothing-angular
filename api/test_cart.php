<html>
<head>
    <title>Test Cart API</title>
</head>
<body>
    <h1>Test Cart API</h1>
    
    <div>
        <h3>Получить корзину:</h3>
        <button onclick="getCart()">Get Cart</button>
    </div>
    
    <div>
        <h3>Добавить товар:</h3>
        <input type="number" id="product_id" placeholder="product_id" value="1">
        <input type="number" id="size_id" placeholder="size_id" value="1">
        <input type="number" id="quantity" placeholder="quantity" value="1">
        <button onclick="addToCart()">Add to Cart</button>
    </div>
    
    <div>
        <h3>Количество товаров:</h3>
        <button onclick="getCartCount()">Get Cart Count</button>
    </div>
    
    <div id="result"></div>
    
    <script>
        const API_BASE = 'http://localhost:80/cart';
        
        async function callAPI(endpoint, method = 'GET', data = null) {
            try {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    credentials: 'include'
                };
                
                if (data) {
                    options.body = JSON.stringify(data);
                }
                
                const response = await fetch(`${API_BASE}/${endpoint}`, options);
                const result = await response.json();
                
                console.log(`${method} ${endpoint}:`, result);
                document.getElementById('result').innerHTML = `<pre>${JSON.stringify(result, null, 2)}</pre>`;
                
                return result;
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('result').innerHTML = `Error: ${error.message}`;
            }
        }
        
        async function getCart() {
            await callAPI('get.php');
        }
        
        async function addToCart() {
            const product_id = document.getElementById('product_id').value;
            const size_id = document.getElementById('size_id').value;
            const quantity = document.getElementById('quantity').value;
            
            await callAPI('add.php', 'POST', {
                product_id: parseInt(product_id),
                size_id: parseInt(size_id),
                quantity: parseInt(quantity)
            });
        }
        
        async function getCartCount() {
            await callAPI('count.php');
        }
    </script>
</body>
</html>