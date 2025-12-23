<html>
<head>
    <title>Test Orders API</title>
</head>
<body>
    <h1>Test Orders API</h1>
    
    <div>
        <h3>Получить адреса:</h3>
        <button onclick="getAddresses()">Get Addresses</button>
    </div>
    
    <div>
        <h3>Добавить адрес:</h3>
        <input type="text" id="country" placeholder="Страна" value="Россия">
        <input type="text" id="city" placeholder="Город" value="Москва">
        <input type="text" id="street" placeholder="Улица" value="Ленина">
        <input type="text" id="house_number" placeholder="Дом" value="10">
        <input type="text" id="apartment" placeholder="Квартира" value="25">
        <input type="text" id="postal_code" placeholder="Индекс" value="123456">
        <label><input type="checkbox" id="is_default"> Адрес по умолчанию</label>
        <button onclick="addAddress()">Add Address</button>
    </div>
    
    <div>
        <h3>Оформить заказ:</h3>
        <select id="shipping_address_id">
            <option value="">Выберите адрес</option>
        </select>
        <select id="payment_method">
            <option value="cash">Наличные</option>
            <option value="card">Карта</option>
        </select>
        <textarea id="notes" placeholder="Примечания"></textarea>
        <button onclick="checkout()">Checkout</button>
    </div>
    
    <div>
        <h3>Получить заказы:</h3>
        <button onclick="getOrders()">Get Orders</button>
    </div>
    
    <div id="result"></div>
    
    <script>
        const API_BASE = 'http://localhost:80';
        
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
        
        async function getAddresses() {
            const result = await callAPI('addresses.php');
            
            // Заполняем select адресов
            if (result.success) {
                const select = document.getElementById('shipping_address_id');
                select.innerHTML = '<option value="">Выберите адрес</option>';
                
                result.addresses.forEach(address => {
                    const option = document.createElement('option');
                    option.value = address.address_id;
                    option.textContent = `${address.country}, ${address.city}, ${address.street} ${address.house_number}`;
                    if (address.is_default) {
                        option.textContent += ' (по умолчанию)';
                    }
                    select.appendChild(option);
                });
            }
            
            return result;
        }
        
        async function addAddress() {
            const address = {
                country: document.getElementById('country').value,
                city: document.getElementById('city').value,
                street: document.getElementById('street').value,
                house_number: document.getElementById('house_number').value,
                apartment: document.getElementById('apartment').value || undefined,
                postal_code: document.getElementById('postal_code').value || undefined,
                is_default: document.getElementById('is_default').checked
            };
            
            await callAPI('addresses.php', 'POST', address);
            
            // Обновляем список адресов
            getAddresses();
        }
        
        async function checkout() {
            const shipping_address_id = document.getElementById('shipping_address_id').value;
            if (!shipping_address_id) {
                alert('Выберите адрес доставки');
                return;
            }
            
            const orderData = {
                shipping_address_id: parseInt(shipping_address_id),
                payment_method: document.getElementById('payment_method').value,
                notes: document.getElementById('notes').value || undefined
            };
            
            await callAPI('checkout.php', 'POST', orderData);
        }
        
        async function getOrders() {
            await callAPI('orders.php');
        }
        
        // Загружаем адреса при загрузке страницы
        window.onload = getAddresses;
    </script>
</body>
</html>