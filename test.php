<!DOCTYPE html>
<html>
<head><title>API Tester</title></head>
<body>

<h3>Get All Products</h3>
<button onclick="getAll()">Get All</button>

<h3>Get by ID</h3>
<input type="text" id="get-id" placeholder="ID">
<button onclick="getById()">Get</button>

<h3>Add Product</h3>
<input type="text" id="product" placeholder="Product name">
<input type="text" id="price" placeholder="Price">
<button onclick="addProduct()">Add</button>

<h3>Update Product</h3>
<input type="text" id="put-id" placeholder="ID">
<input type="text" id="put-product" placeholder="New name">
<input type="text" id="put-price" placeholder="New price">
<button onclick="updateProduct()">Update</button>

<h3>Delete Product</h3>
<input type="text" id="delete-id" placeholder="ID">
<button onclick="deleteProduct()">Delete</button>

<pre id="result"></pre>

<script>
const BASE = 'http://localhost/product-api/index.php/api/products';

async function getAll() {
  const res = await fetch(BASE);
  const data = await res.json();
  document.getElementById('result').textContent = JSON.stringify(data, null, 2);
}

async function getById() {
  const id = document.getElementById('get-id').value;
  const res = await fetch(BASE + '/' + id);
  const data = await res.json();
  document.getElementById('result').textContent = JSON.stringify(data, null, 2);
}

async function addProduct() {
  const res = await fetch(BASE, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      product: document.getElementById('product').value,
      price: document.getElementById('price').value
    })
  });
  const data = await res.json();
  document.getElementById('result').textContent = JSON.stringify(data, null, 2);
}

async function updateProduct() {
  const id = document.getElementById('put-id').value;
  const res = await fetch(BASE + '/' + id, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      product: document.getElementById('put-product').value,
      price: document.getElementById('put-price').value
    })
  });
  const data = await res.json();
  document.getElementById('result').textContent = JSON.stringify(data, null, 2);
}

async function deleteProduct() {
  const id = document.getElementById('delete-id').value;
  const res = await fetch(BASE + '/' + id, { method: 'DELETE' });
  const data = await res.json();
  document.getElementById('result').textContent = JSON.stringify(data, null, 2);
}
</script>

</body>
</html>