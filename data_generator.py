import pandas as pd
import numpy as np

def generate_data(n=500):
    data = []
    categories = {'Medis': 0, 'Sembako': 1, 'Peralatan': 2}
    
    for _ in range(n):
        rasio_korban = np.random.uniform(0, 1)
        kategori = np.random.choice(list(categories.keys()))
        skala_permintaan = np.random.randint(1, 100)
        
        # Rule-based logic untuk label
        urgensi = 0 # Rendah
        if rasio_korban > 0.7 and kategori == 'Medis':
            urgensi = 2 # Tinggi
        elif rasio_korban > 0.4 or skala_permintaan > 50:
            urgensi = 1 # Sedang
            
        data.append([rasio_korban, skala_permintaan, categories[kategori], urgensi])
        
    df = pd.DataFrame(data, columns=['rasio_korban', 'skala_permintaan', 'kategori_encoded', 'urgensi'])
    df.to_csv('data_demand.csv', index=False)
    print("File data_demand.csv berhasil dibuat.")

if __name__ == "__main__":
    generate_data()