<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center><h1><u>SINTAXIS DE JAVA</u></h1></center>
    <p> La sintaxis de Java es que en cada instrucción termina con un punto y coma (;) y los bloques de código se agrupan entre llaves {}.
     Todo programa en Java debe estar dentro de una clase, y la ejecución comienza desde el método principal llamado main() public class<br> 
     Ejemplo:
     <br>
     

     ç
      public static void main(String[] args) {<br>
        System.out.println("Hola Mundo");
         }
      }
    </p> 
    <center><h1><u>ESTRUCTURAS REPETITIVAS</u></h1></center>
    <p>Las estructuras repetitivas permiten ejecutar un bloque de código varias veces mientras se cumpla una condición. Las principales son:</p>
     <h2>For:</h2> 
     <p>Se usa cuando se sabe cuántas veces se repetirá la acción.<br>
     for(i=1; i<=10; i++) {
     System.out.println(i);}</p>
    <h2>While:</h2>
    <p>Se usa cuando no se sabe cuántas veces se repetirá la acción, pero se tiene una condición.<br>
    while(condición) {
   código que se repetirá
    }</p>
    <h2>Do-While:</h2>
    <p>Similar a while, pero garantiza que el bloque de código se ejecute al menos una vez.<br>
        do {
     codigo que se ejecutara
    } while (condición);
    </p>
    <center><h1><u>POO (Atributos y Métodos)</u></h1></center>
    <p>La POO es el modelo principal que utiliza Java, el cual representa los elementos del mundo real como objetos dentro del programa donde cada objeto tiene atributos (características) y métodos (acciones que puede realizar).</p>
    Por lo tanto incluye una clasee (plantilla o modelo que define los atributos y métodos) y el objeto (instancia de una clase ).
    <h2>Atributos: </h2>
    <p>Son las variables que describen al objeto, es decir, sus características</p>
    <h2>Métodos:</h2> 
    <p>Son las funciones que realizan acciones sobre el objeto, es decir las acciones que puede realizar.</p>
    <p>Ejemplo:
    Una clase llamada “Persona” puede tener atributos como “nombre” y “edad”, y métodos como “hablar()” o “caminar()”.</p>
    <center><h1><u>HERENCIA</u></h1></center>
    <p>Se define como herenciaa la creaciòn de nuevas clases basadas en clases ya existentes.La clase que es heredada se conoce cmo clase base o superclase y la nueva clase se llama subclase.<br>Por lo tanto, permite a las subclases heredar atributos y métodos de la clase base.Algunas de las funciones son:</p>
    <ul>
      <li>Evitar repetir el codigo</li>
      <li>Mas rapiudo y facil de heredar atributos</li>
      <li>Organizar mejor los programas</li>
    </ul>
    <h2>¿Como podemos definir?</h2>
    <p>Para definir la herencia debemos usar "extends" en la clase que queremos heredar,  asi el codigo entenderá que atributos y metodos queremos heredar:<br>
    class Hija extends Padre {
       //Código de la clase
    }</p>
   <p>
    Ejemplo:<br>
    class Animal {
    }
    <br>
   class Perro extends Animal {
    }
    
  
   </p>







    
   







    
</body>
</html>