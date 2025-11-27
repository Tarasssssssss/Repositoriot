'''
class Persona:
    nombre = ''
    nif = ''
    nota = 0.0

# metodos imprimir
    def imprimir(self):
        print ('nombre:', self.nombre, 'nif:', self.nif, 'nota:', self.nota)

persona1 = Persona()
persona1.nombre = 'ana'
persona1.nif = '888888b'
persona1.nota = 8.4
persona1.imprimir()
'''
class Persona:
    def __init__(self,nombre,nif,nota):
        self.nombre = nombre
        self.nif = nif
        self.nota = nota
# metodos imprimir
    def imprimir(self):
        print ('nombre: '+self.nombre+' nif: '+self.nif+' nota: '+str(self.nota))
    
    def __str__(self):
        return 'nombre: '+ self.nombre + ' nif: ' + self.nif + ' nota: ' + str(self.nota)

persona1 = Persona('ana', '777fffff8', 4)
persona2 = Persona('ana1', '666fffff8', 5)
persona3 = Persona('ana2', 'ffffffff8', 5)
alumnos = {}
alumnos[persona1.nif]=persona1
alumnos[persona2.nif]=persona2
alumnos[persona3.nif]=persona3


seguir = True
while (seguir):
    print("0-imprimir todos los alumnos")
    print("1-dar de alta un alumno")
    print("2-dar de baja un alumno")
    print("3-modificar un alumno por nif")
    print("4-listado de notas dentro de un intervalo")
    print("5-nota media, maxima, minima y la varianza")
    print("9-salir")
    opcion = int(input("Introduce una opcion: "))
    match opcion:
        case 0:
            for c, v in alumnos.items():
                print("Nif:", c, "Alumno:", v)
        case 1:
            nif = input("introduzca nif")
            if nif in alumnos:
                print("nif existe")
            else:
                nombre = input("introduzca nombre")
                nota = float(input("introduzca nota"))
                alumnos[nif]=Persona(nombre, nif, nota)
                print("alumno dado de alta")
        case 2:
            nif = input("introduzca nif")
            if nif in alumnos:
                del alumnos[nif]
                print("alumno eliminado corectamente")
            else:
                print("alumno no existe")
        case 3:
            nif = input("introduzca nif")
            if nif in alumnos:
                nota = float(input("introduzca nota"))
                alumnos[nif].nota=nota
                print("alumno modificado corectamente")
            else:
                print("alumno no existe")
        case 4:
            num1 = float(input("introduce primer numero"))
            num2 = float(input("introduce segundo numero"))
            for c, v in alumnos.items():
                if v.nota >= num1 and v.nota <= num2:
                    print(c,'-->', v)
        case 5:
            nota_suma = 0
            for c, v in alumnos.items():
                nota_suma += v.nota
            nota_media = nota_suma/len(alumnos)
            for c, v in alumnos.items():
                varianza += (v.nota-nota_media)**2
            varianza = varianza/len(alumnos)
            desviacion = varianza ** 0.5
            print("media", nota_media, "desviacion", desviacion)
        case 9: 
            seguir = False
        case _: 
            print("Opcion no valida")
print("Fin del programa")
   