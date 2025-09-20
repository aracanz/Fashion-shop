
let cart = [];

function addToCart(nama, harga, img) {
  cart.push({nama, harga, img});
  localStorage.setItem("cart", JSON.stringify(cart));
  alert(nama + " ditambahkan ke keranjang!");
}
