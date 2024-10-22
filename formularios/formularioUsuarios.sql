CREATE TABLE `carrera-2024` (
  `id` int(11) NOT NULL,
  
 `nombre` text NOT NULL ,
 `edad` text NOT NULL ,
 `curp` text NOT NULL ,
 `sexo` text NOT NULL ,
 `email` text NOT NULL ,
 `distancia` text NOT NULL ,
 `discapacidad` text NOT NULL ,
 `fecha` text NOT NULL 
  
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `carrera-2024`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `carrera-2024`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;
