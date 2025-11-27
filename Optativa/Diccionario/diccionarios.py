#agenda = {"Juan": {"luis": 22222, "rosa": 44444, "ana": 44566},
#             "pepe":{"luis": 123, "rosa1": 345, "ana1": 455},
#             "manuel":{"luis2": 6666, "rosa2": 45678, "ana2": 5432}}
#seguir = True
#
#while True:
#    print("0-imprimir la lista de agenda")
#    print("1-ver todos los clientes de un contacto")
#    print("2-sacar un cliente de un contacto")
#    print("3-añdir un cliente a un contacto")
#    print("4-borrar un cliente de un contacto")
#    print("5-añadir un contacto a la agenda")
#    print("6-borrar un contacto de la agenda")
#    print("7-imprimir contactos que esta en un cliente")
#    print("9-salir")
#    opcion = int(input("Introduce una opcion: "))
#    match opcion:
#        case 0:
#            for c, v in agenda.items():
#                print("Contacto:", c, "Clientes:", v)
#                
#            break
#        case 1:
#            contacto = input("Introduce el contacto: ")
#            clientes = agenda.get(contacto)
#            if(clientes == None):
#                print("El contacto no existe")
#            else:
#                print(clientes)
#            break
#        case 2:
#            contacto = input("Introduce el contacto: ")
#            cliente = input("Introduce el cliente: ")
#            clientes = agenda.get(contacto)
#            if(clientes == None):
#                print("El contacto no existe")
#            else:
#                telefono = clientes.get(cliente)
#                if(telefono == None):
#                    print("El cliente no existe")
#                else:
#                    print("El telefono de", cliente, "es:", telefono)
#        case 3:
#            contacto = input("Introduce el contacto:")
#            anyadirCliente = input("Introduce el cliente:")
#            anyadirTelefono = int(input("Introduce el telefono:"))
#            clientes = agenda.get(contacto)
#            if(clientes == None):
#                print("El contacto no existe")
#            else:
#                clientes[anyadirCliente] = anyadirTelefono
#                print("Cliente añadido")
#        case 4:
#            contacto = input("Introduce el contacto:")
#            borrarCliente = input("Introduce el cliente:")
#            clientes = agenda.get(contacto)
#            if(clientes == None):
#                print("El contacto no existe")
#            else:
#                telefono = clientes.get(borrarCliente)
#                if(telefono == None):
#                    print("El cliente no existe")
#                else:
#                    del clientes[borrarCliente]
#                    print("Cliente borrado")
#        case 5:
#            nuevoContacto = input("Introduce el nuevo contacto:")
#            if nuevoContacto in agenda:
#                print("El contacto ya existe")
#            else:
#                agenda[nuevoContacto] = {}
#                print("Contacto añadido")
#        case 6:
#            borrarContacto = input("Introduce el contacto a borrar:")
#            if borrarContacto in agenda:
#                del agenda[borrarContacto]
#                print("Contacto borrado")
#            else:
#                print("El contacto no existe")
#        case 7:
#            #clienteBuscado = input("Introduce el cliente a buscar:")
#            #contactosEncontrados = []
#            #for contacto, clientes in agenda.items():
#            #    if clienteBuscado in clientes:
#            #        contactosEncontrados.append(contacto)
#            #    else:
#            #        continue
#            #if contactosEncontrados:
#            #    print("El cliente", clienteBuscado, "esta en los contactos:", contactosEncontrados)
#            #else:
#            #    print("El cliente no esta en ningun contacto")
#            cliente = input("Introduce el cliente:")
#            for c, v in agenda.items():
#                aux = v.get(cliente)
#                if aux is not None:
#                    print("El cliente", cliente, "esta en el contacto:", c)
#                if cliente in v:
#                    print("El cliente", cliente, "esta en el contacto:", c)
#                    
#        case 9: 
#            seguir = False
#        case _: 
#            print("Opcion no valida")
#print("Fin del programa")



oposicion = {"Juan": {"fisica": 3.4, "psicotecnico": 5, "test": 5},
             "pepe":{"fisica": 6.4, "psicotecnico": 5.5, "test": 5.7},
             "manuel":{"fisica": 7.4, "psicotecnico": 5, "test": 6}}
resultado = []
for nombre, notas in oposicion.items():
    apto = True
    sumNotas = 0
    for prueba, nota in notas.items():
        sumNotas += nota
        if nota < 5:
            apto = False
            break
    media = sumNotas / len(notas)
    if apto:
        resultado.append(["apto", round(media,2)])
    else:
        resultado.append(["no apto", round(media,2)])
print(resultado)

## el candidato apto o no apto segun las notas que sean mayores o iguales a 5
#for candidato, pruebas in oposicion.items():
#    apto = True
#    for prueba, nota in pruebas.items():
#        if nota < 5:
#            apto = False
#            break
#    if apto:
#        print("El candidato", candidato, "es apto")
#    else:
#        print("El candidato", candidato, "no es apto")
#
## La nota que ha sacado cada candidato en cada prueba
#for candidato, pruebas in oposicion.items():
#    print("Candidato:", candidato)
#    for prueba, nota in pruebas.items():
#        print("  Prueba:", prueba, "Nota:", nota)
## nota media de cada candidato
#for candidato, pruebas in oposicion.items():
#    suma_notas = 0
#    numero_pruebas = 0
#    for prueba, nota in pruebas.items():
#        suma_notas += nota
#        numero_pruebas += 1
#    nota_media = suma_notas / numero_pruebas
#    print("La nota media de", candidato, "es:", nota_media)
#            
#
#            