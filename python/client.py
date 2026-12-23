import requests

class SmmPanelViClient:
    API_URL = "https://smmpanelvi.com/api/v2"

    def __init__(self, api_key: str):
        self.api_key = api_key

    def _post(self, payload: dict) -> dict:
        data = {"key": self.api_key, **payload}
        resp = requests.post(self.API_URL, data=data, timeout=30)
        resp.raise_for_status()
        return resp.json()

    def balance(self) -> dict:
        return self._post({"action": "balance"})

    def services(self) -> list:
        return self._post({"action": "services"})

    def add_order(self, service_id: int, link: str, quantity: int) -> dict:
        return self._post({
            "action": "add",
            "service": service_id,
            "link": link,
            "quantity": quantity,
        })

    def status(self, order_id: int) -> dict:
        return self._post({"action": "status", "order": order_id})

if __name__ == "__main__":
    client = SmmPanelViClient("YOUR_API_KEY")
    print(client.balance())
