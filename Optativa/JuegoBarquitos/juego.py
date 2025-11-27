import random
print("---------------------------")
print("=== JUEGO DE LOS BARCOS ===")
print("---------------------------")

while True:
    try:
        nivel = int(input("Introduce el nivel de dificultad entre 1 y 100: "))
        if 1 <= nivel <= 100:
            break
        else:
            print("Debe ser un numero entre 1 y 100.")
    except ValueError:
        print("Debes introducir un número valido.")

while True:
    try:
        barco = int(input("Introduce el numero de barcos entre 1 y 5: "))
        if 1 <= barco <= 5:
            break
        else:
            print("Debe ser un numero entre 1 y 5.")
    except ValueError:
        print("Debes introducir un numero valido.")

mapa = [[0 for _ in range(nivel)] for _ in range(nivel)]

pocicion = []
while len(pocicion) < barco:
    x = random.randint(0, nivel - 1)
    y = random.randint(0, nivel - 1)
    if (x, y) not in pocicion:
        pocicion.append((x, y))
        mapa[x][y] = 1  

marcoMapa = [["-" for _ in range(nivel)] for _ in range(nivel)]

intentos = 0
barcosHundidos = 0

print("Dispara introduciendo coordenadas X e Y de 0 a", nivel - 1)

while barcosHundidos < barco:
    for fila in marcoMapa:
        print(" ".join(fila))
    print()

    try:
        x = int(input("Introduce coordenada X: "))
        y = int(input("Introduce coordenada Y: "))

        if not (0 <= x < nivel and 0 <= y < nivel):
            print("Coordenadas fuera del tablero.")
            continue

        intentos += 1

        if mapa[x][y] == 1:
            print("El barco undido")
            marcoMapa[x][y] = "X"
            mapa[x][y] = -1  
            barcosHundidos += 1
        elif marcoMapa[x][y] == "0" or marcoMapa[x][y] == "X":
            print("Ya has disparado ahi.")
        else:
            print("Agua...")
            marcoMapa[x][y] = "0"

    except ValueError:
        print("Por favor introduce números válidos.")
print("----------------------------")
print("Fin del juego, has hundido todos los barcos")
print("----------------------------")
print("Intentos totales: " + str(intentos))