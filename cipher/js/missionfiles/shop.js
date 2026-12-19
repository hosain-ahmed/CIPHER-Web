function renderRows() {
  if (CIPHER_DATA.shop.length === 0) {
    $("shopRows").innerHTML =
      '<tr><td colspan="4" class="muted">The shop is empty right now.</td></tr>';
    return;
  }

  $("shopRows").innerHTML = CIPHER_DATA.shop.map(function (item) {
    return `
      <tr>
        <td class="item-name">${escapeHtml(item.name)}</td>
        <td class="muted">${escapeHtml(item.effect)}</td>
        <td class="num mono">${escapeHtml(item.price)} Coins</td>
        <td class="num">
          <button class="btn btn-primary btn-buy" disabled>Buy (preview)</button>
        </td>
      </tr>`;
  }).join("");
}

renderRows();
