import statistics

# Input 10 bilangan dari pengguna
data = []
print("Masukkan 10 bilangan:")
for i in range(10):
    num = float(input(f"Bilangan ke-{i+1}: "))
    data.append(num)

# Menghitung rerata, median, dan modus
rerata = statistics.mean(data)
median = statistics.median(data)

try:
    modus = statistics.mode(data)
except statistics.StatisticsError:
    modus = "Tidak ada modus (data tidak unik)"

# Menampilkan hasil
print(f"\nNilai Rerata: {rerata}")
print(f"Nilai Median: {median}")
print(f"Nilai Modus: {modus}")

import numpy as np
import matplotlib.pyplot as plt

# Rentang nilai θ dari 0 sampai 4π
theta = np.linspace(0, 4 * np.pi, 1000)
y = np.sin(theta)

# Membuat grafik
plt.plot(theta, y, label='y = sin(θ)', color='blue')
plt.title('Grafik Fungsi y = sin(θ)')
plt.xlabel('θ (radian)')
plt.ylabel('y')
plt.grid()
plt.legend()
plt.show()