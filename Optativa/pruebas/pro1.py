#items = [1, 3, 5, 7, 9]
#for i in items:
#   print(i)
"""
numeros = range(1, 101, 1)
for n in numeros:
    primo = True
    for j in range(2, int(n/2)+1):
        if (n%j==0):
            primo = False
            break
    if primo:
        print(n)
"""
'''
contador = 0
while(contador > 0):
    print(contador)
    contador = contador - 1
'''
'''
def factorial(n):
    if(n==0):
        return 1
    else:
        return n * factorial(n - 1)

numero = int(input("introduzca un número "))
print(factorial(numero))
'''

'''
def potencia(base, exponente):
    if(exponente==0):
        return 1
    else:
        return base * potencia(base, exponente - 1)
base = int(input("introduzca la base "))
exponente = int(input("introduzca el exponente "))
print(potencia(base, exponente))
'''
'''
notas = [3, 5, 6, 7, 8, 7, 7]
print(len(notas))
print(notas[0])
print(notas[3:])
notas[0] = 8
notas.append(9)
print(notas)
notas.reverse()
print(notas)
notas.insert(1, 10)
print(notas)
'''

'''
print("Introduzca una palabra letra a letra")
palabra = []
salir = False

while(not salir):
    letra = input("Introduzca letra minuscula  0 fin")
    if(letra != "0"):
        palabra.append(letra)
    else:
        salir = True
        
palabra_aux = palabra.copy()
palabra_aux.reverse()
if(palabra_aux == palabra):
    print("palindromo")
else:
    print("no palindromo")
'''
'''
alumnos = ["jose", "ana", "angel", "rosa"]
notas = [3.4, 5.6, 6.7, 4.2]

for i in range(len(notas)):
    if(notas[i] >= 5):
        print(alumnos[i] + " " + str(notas[i]))
'''
'''
matriz = [[3, 5], [4, 7]]
print(matriz[0])
print(matriz[1])
print(matriz[1][1])
'''

'''
matriz = [[3, 5], [4, 7]]
for a in matriz:
    for b in a:
        print(b)
'''
'''
alumnos = ["alumno1", "alumno2", "alumno3", "alumno4"]
notas2x2 = [[5.6, 6.1, 7.9], 
            [7, 5.1, 9],
            [4.1, 3, 2.5],
            [3.8, 9, 2.1]]
nota_final = []

for i in range(len(notas2x2)):
    suma = 0
    for j in range(len(notas2x2[i])):
        suma += notas2x2[i][j]
    media = suma / len(notas2x2[i])
    nota_final.append(round(media, 2))

for i in range(len(nota_final)):
    print(alumnos[i] + " " + str(nota_final[i]))
'''
'''
conjunto1 = {"A", "B", "C", "D"}
conjunto2 = {"C", "D", "E", "F"}

for v in conjunto1:
    print(v)

conjunto3 = conjunto1 & conjunto2
for v in conjunto3:
    print(v)

conjunto4 = 
'''

telefonos = {"juan":9999999,"luis":8888888,"ana":6666666}
for clave, valor in telefonos.items():
    print(clave + " - " + str(valor))

telefonos["ana"] = 1234
for clave, valor in telefonos.items():
    print(clave + " - " + str(valor))

telefonos["pepe"] = 45678
for clave, valor in telefonos.items():
    print(clave + " - " + str(valor))
    
telefono_aux = telefonos["pepe"]
print(telefono_aux)
        

        






