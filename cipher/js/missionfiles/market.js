function init() {
  const me = previewAgent;
  const coinText = me.coins + " Coins";

  document.getElementById("navCoins").textContent = coinText;
  document.getElementById("balance").textContent = coinText;
}

init();
