import requests

url = 'http://localhost/Project/Login/CRUD/read_user.php'
user_id = 1
params = {'id': user_id}  

try:
    response = requests.get(url, params=params) 
    if response.status_code == 200:
        user_data = response.json()
        print("User Data:", user_data)
    else:
        print(f"Failed to retrieve data. Status code: {response.status_code}")
        print("Error:", response.text)

except requests.exceptions.RequestException as e:
    print("An error occurred:", e)
except ValueError:
    print("Invalid JSON returned!")
    print(response.text)