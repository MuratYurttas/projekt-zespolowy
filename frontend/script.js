const API_URL = "../api/products.php";

async function loadProducts() {
  const res = await fetch(API_URL);
  const data = await res.json();
  const tbody = document.getElementById("productTable");
  tbody.innerHTML = "";
  data.forEach(p => {
    tbody.innerHTML += `
      <tr>
        <td>${p.id}</td>
        <td>${p.name}</td>
        <td>${p.sku}</td>
        <td>${p.price}</td>
        <td>${p.category || "-"}</td>
        <td>${p.stock}</td>
        <td>
          <button onclick="editProduct(${p.id}, '${p.name}', '${p.sku}', ${p.price}, '${p.category}', ${p.stock})">Edytuj</button>
          <button onclick="deleteProduct(${p.id})">Usuń</button>
        </td>
      </tr>
    `;
  });
}

document.getElementById("productForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const id = document.getElementById("id").value;
  const product = {
    name: document.getElementById("name").value,
    sku: document.getElementById("sku").value,
    price: parseFloat(document.getElementById("price").value),
    category: document.getElementById("category").value,
    stock: parseInt(document.getElementById("stock").value)
  };
  if (id) {
    await fetch(`${API_URL}?id=${id}`, {
      method: "PUT",
      body: JSON.stringify(product)
    });
  } else {
    await fetch(API_URL, {
      method: "POST",
      body: JSON.stringify(product)
    });
  }
  e.target.reset();
  loadProducts();
});

async function deleteProduct(id) {
  await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
  loadProducts();
}

function editProduct(id, name, sku, price, category, stock) {
  document.getElementById("id").value = id;
  document.getElementById("name").value = name;
  document.getElementById("sku").value = sku;
  document.getElementById("price").value = price;
  document.getElementById("category").value = category;
  document.getElementById("stock").value = stock;
}

loadProducts();
