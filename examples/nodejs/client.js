class SmmPanelViClient {
  constructor(apiKey) {
    this.apiUrl = 'https://smmpanelvi.com/api/v2';
    this.apiKey = apiKey;
  }

  async request(payload) {
    const body = new URLSearchParams({ key: this.apiKey, ...payload });
    const res = await fetch(this.apiUrl, { method: 'POST', body });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.json();
  }

  balance() { return this.request({ action: 'balance' }); }
  services() { return this.request({ action: 'services' }); }
  status(orderId) { return this.request({ action: 'status', order: orderId }); }
  addOrder(service, link, quantity) {
    return this.request({ action: 'add', service, link, quantity });
  }
}

// Usage (Node 18+):
const api = new SmmPanelViClient('YOUR_API_KEY');
api.balance().then(console.log);
