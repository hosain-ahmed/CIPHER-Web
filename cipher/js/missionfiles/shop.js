const state = {
  me: null,
  items: []
};

const $ = (id) => document.getElementById(id);

function esc(value) {
  return String(value).replace(/[&<>"']/g, function (character) {
    const entities = {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    };
    return entities[character];
  });
}

function renderBalance() {
  const coinText = state.me.coins + " Coins";

  $("navCoins").textContent = coinText;
  $("balance").textContent = coinText;
}

function renderRows() {
  if (state.items.length === 0) {
    $("shopRows").innerHTML =
      '<tr><td colspan="4" class="muted">The shop is empty right now.</td></tr>';
    return;
  }

  $("shopRows").innerHTML = state.items.map(function (item) {
    return `
      <tr>
        <td class="item-name">${esc(item.name)}</td>
        <td class="muted">${esc(item.effect)}</td>
        <td class="num mono">${esc(item.price)} Coins</td>
        <td class="num">
          <button class="btn btn-primary btn-buy" disabled>Buy (preview)</button>
        </td>
      </tr>`;
  }).join("");
}

function init() {
  state.me = previewAgent;
  state.items = CIPHER_DATA.shop;

  renderBalance();
  renderRows();
}

init();
