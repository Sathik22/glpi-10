import requests
import time
import json
import urllib3

# Disable SSL warnings
urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

GLPI_URL = "http://172.16.195.3/apirest.php"
GLPI_APP_TOKEN = "4AQtKUIbHt2vbuAydrdGYUEnVepviDb1YjdibNOB"
GLPI_USER_TOKEN = "ncJwK3CQyUNRhbKUkazhFlaXgMExoMwW2A00THyb"

HEADERS = {
    "Content-Type": "application/json",
    "App-Token": GLPI_APP_TOKEN,
    "Authorization": f"user_token {GLPI_USER_TOKEN}"
}

# Track processed log IDs to avoid duplicate tickets
processed_logs = set()

def init_session():
    r = requests.get(f"{GLPI_URL}/initSession", headers=HEADERS, verify=False)
    r.raise_for_status()
    return r.json()["session_token"]

def kill_session(session_token):
    requests.get(f"{GLPI_URL}/killSession", headers={**HEADERS, "Session-Token": session_token}, verify=False)

def get_computers(session_token):
    r = requests.get(f"{GLPI_URL}/Computer", headers={**HEADERS, "Session-Token": session_token}, verify=False)
    r.raise_for_status()
    return r.json()

def get_logs(session_token, computer_id):
    r = requests.get(f"{GLPI_URL}/Computer/{computer_id}/Log", headers={**HEADERS, "Session-Token": session_token}, verify=False)
    r.raise_for_status()
    return r.json()

def create_ticket(session_token, computer_id, computer_name, log_entry):
    # Ticket title with computer name
    title = f"Change detected on {computer_name} (ID {computer_id})"

    content = f"""
Computer Name: {computer_name}
Computer ID: {computer_id}
Changed Field: {log_entry.get('itemtype_link', 'Unknown')}
Old Value: {log_entry.get('old_value', 'N/A')}
New Value: {log_entry.get('new_value', 'N/A')}
Changed By: {log_entry.get('user_name', 'Unknown')}
Change Date: {log_entry.get('date_mod', 'Unknown')}
"""

    # Properly link ticket to the computer
    payload = {
        "input": {
            "name": title,
            "content": content,
            "itilcategories_id": 1,   # adjust to your GLPI category
            "type": 1,                # incident
            "status": 1,              # new
            "items": [                # linked items
                {
                    "itemtype": "Computer",
                    "items_id": computer_id
                }
            ]
        }
    }

    r = requests.post(f"{GLPI_URL}/Ticket", headers={**HEADERS, "Session-Token": session_token},
                      data=json.dumps(payload), verify=False)

    if r.status_code == 201:
        print(f"[+] Ticket created and linked to {computer_name} (ID {computer_id}), Log {log_entry['id']}")
    else:
        print(f"[!] Failed to create ticket: {r.status_code} {r.text}")

def monitor_changes():
    session_token = init_session()
    print(f"Connected to GLPI, session token: {session_token}")
    print("Monitoring started...")

    try:
        while True:
            computers = get_computers(session_token)
            print(f"DEBUG: Found {len(computers)} computers")

            for comp in computers:
                comp_id = comp.get("id")
                comp_name = comp.get("name", f"ID {comp_id}")

                logs = get_logs(session_token, comp_id)
                print(f"DEBUG: logs for {comp_name} (ID {comp_id}): {type(logs)} -> {logs[:2]}...")  # preview logs

                for log in logs:
                    log_id = log["id"]
                    if log_id not in processed_logs:
                        # Avoid creating tickets for "empty" changes
                        if log.get("old_value") or log.get("new_value"):
                            create_ticket(session_token, comp_id, comp_name, log)
                        processed_logs.add(log_id)

            time.sleep(30)  # check every 30s
    except KeyboardInterrupt:
        print("Stopping monitoring...")
    finally:
        kill_session(session_token)

if __name__ == "__main__":
    monitor_changes()

