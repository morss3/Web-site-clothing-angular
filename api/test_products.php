<!DOCTYPE html>
<html>
<head>
    <title>Test Products API (Simple)</title>
</head>
<body>
    <h1>Test Products API (Simple)</h1>
    
    <div>
        <h3>Получить все категории:</h3>
        <button onclick="getCategories()">Get Categories</button>
    </div>
    
    <div>
        <h3>Получить товары:</h3>
        <select id="category_id">
            <option value="">Все категории</option>
        </select>
        <label>
            <input type="checkbox" id="in_stock"> Только в наличии
        </label>
        <input type="text" id="search" placeholder="Поиск...">
        <button onclick="getProducts()">Get Products</button>
    </div>
    
    <div>
        <h3>Получить один товар:</h3>
        <input type="number" id="product_id" placeholder="ID товара" value="1">
        <button onclick="getProduct()">Get Product</button>
    </div>
    
    <div id="result"></div>
    
    <script>
        const API_BASE = 'http://localhost:80';
        
        async function callAPI(endpoint, params = {}) {
            try {
                // Формируем URL с параметрами
                const url = new URL(`${API_BASE}/${endpoint}`);
                Object.keys(params).forEach(key => {
                    if (params[key] !== null && params[key] !== '') {
                        url.searchParams.append(key, params[key]);
                    }
                });
                
                const response = await fetch(url, {
                    credentials: 'include'
                });
                const result = await response.json();
                
                console.log(`GET ${endpoint}:`, result);
                document.getElementById('result').innerHTML = `<pre>${JSON.stringify(result, null, 2)}</pre>`;
                
                return result;
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('result').innerHTML = `Error: ${error.message}`;
            }
        }
        
        async function getCategories() {
            const result = await callAPI('categories.php');
            
            // Заполняем select категорий
            if (result.success) {
                const select = document.getElementById('category_id');
                select.innerHTML = '<option value="">Все категории</option>';
                
                result.categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.category_id;
                    option.textContent = category.name;
                    select.appendChild(option);
                    
                    // Добавляем подкатегории
                    category.subcategories.forEach(subcategory => {
                        const subOption = document.createElement('option');
                        subOption.value = subcategory.category_id;
                        subOption.textContent = `- ${subcategory.name}`;
                        select.appendChild(subOption);
                    });
                });
            }
        }
        
        async function getProducts() {
            const params = {
                category_id: document.getElementById('category_id').value || undefined,
                in_stock: document.getElementById('in_stock').checked ? 'true' : undefined,
                search: document.getElementById('search').value || undefined
            };
            
            await callAPI('products.php', params);
        }
        
        async function getProduct() {
            const product_id = document.getElementById('product_id').value;
            if (!product_id) return;
            
            await callAPI('product.php', { id: product_id });
        }
        
        // Загружаем категории при загрузке страницы
        window.onload = getCategories;
    </script>
</body>
</html>