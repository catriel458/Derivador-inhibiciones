# Derivador Inhbiciones
Este repo contiene el nuevo proyecto del Derivador para Inhbiciones, el cual tiene por objetivo facilitar el trabajo diario de los usuarios del departamento.

## Tech stack
Este proyecto utiliza PHP 7.3.33, heredado de la disponibilidad de los servidores (poseidon).
Se utiliza [Codeigniter 3](https://www.codeigniter.com/userguide3/general/welcome.html) como framework principal, siguiendo el patrón MVC.

## Base de datos
`db-backup.sql` contiene un backup actualizado de la base de datos en PostgreSQL, el cual puede ser restaurado para que la misma se mantenga unificada entre todos los programadores. Quedan pendiente 2 tareas:
- Implementar *migrations* (nativas en codeigniter)
- Implementar la base de datos en desarrollo. *Para implementar esto es necesario acordar la ubicación de la misma, ya sea base o esquema*