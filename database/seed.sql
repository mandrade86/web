-- Datos demo — ejecutar después de schema.sql
-- Usuario admin: admin@lares.hn / password  (cambiar en producción)

SET NAMES utf8mb4;

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`) VALUES
(1, 'Administrador', 'admin@lares.hn', '$2y$12$ERPkCZ.tYPonE2IgAa9aE.jhthaOS9P1bIL1Y8TdZoJyMIK7avHBG', 'admin', 1);

INSERT INTO `branding_settings` (`id`, `site_name`, `tagline`, `primary_logo`, `secondary_logo`, `favicon`, `primary_font`, `secondary_font`, `custom_font_css_url`, `primary_color`, `secondary_color`, `accent_color`, `button_color`, `link_color`, `footer_color`) VALUES
(1, 'Lares Inmobiliaria', 'Construimos espacios para tu próxima historia', NULL, NULL, NULL, 'Montserrat', 'Montserrat', NULL, '#0f2744', '#f5f3ef', '#c9a962', '#0f2744', '#0f2744', '#0a1a2e');

INSERT INTO `site_settings` (`id`, `contact_email`, `contact_phone`, `whatsapp_number`, `whatsapp_default_message`, `whatsapp_float_enabled`, `whatsapp_on_projects`, `whatsapp_on_contact`, `address`, `google_maps_embed`, `facebook_url`, `instagram_url`, `linkedin_url`, `youtube_url`, `site_description`, `contact_hours`, `maintenance_mode`, `maintenance_message`) VALUES
(1, 'info@lares.hn', '+504 2234-5600', '50499999999', 'Hola Lares, me interesa conocer más sobre sus desarrollos.', 1, 1, 1, 'Col. Lomas del Guijarro, Tegucigalpa, Francisco Morazán, Honduras', NULL, NULL, NULL, NULL, NULL, 'Desarrolladora inmobiliaria premium en Honduras.', 'Lun–Vie 8:00–17:30, Sáb 9:00–13:00', 0, NULL);

INSERT INTO `home_sections` (`section_key`, `title`, `subtitle`, `body`, `image_path`, `cta_primary_label`, `cta_primary_url`, `cta_secondary_label`, `cta_secondary_url`, `commercial_cards_json`, `sort_order`, `is_active`) VALUES
('hero', 'Construimos espacios para tu próxima historia', 'Diseño urbano, vistas privilegiadas y comunidades vibrantes en las mejores ciudades de Honduras.', NULL, NULL, 'Ver proyectos', '/proyectos', 'Conocer Lares', '/nosotros', NULL, 10, 1),
('featured_intro', 'Proyectos destacados', 'Selección curada de desarrollos emblemáticos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 1),
('commercial', 'Invertir con Lares', 'Estrategia, ubicación y producto para una inversión sólida.', 'Acompañamos a inversionistas locales y regionales con transparencia y visión de largo plazo.', NULL, 'Conocer proyectos', '/proyectos', NULL, NULL, '[{"title":"Alta plusvalía","image":null},{"title":"Ubicaciones estratégicas","image":null},{"title":"Proyectos de lujo","image":null}]', 40, 1),
('institutional', 'Creando proyectos icónicos', 'Diseño que redefine la ciudad', 'Somos un equipo multidisciplinario enfocado en arquitectura contemporánea, sostenibilidad y valor comunitario.', NULL, NULL, NULL, NULL, NULL, NULL, 50, 1),
('contact_cta', '¿Listo para el siguiente paso?', 'Agenda una visita o solicita información detallada de nuestros desarrollos.', NULL, NULL, 'Contactar', '/contacto', NULL, NULL, NULL, 60, 1);

INSERT INTO `blog_categories` (`name`, `slug`) VALUES
('Inversión', 'inversion'),
('Tendencias', 'tendencias'),
('Ciudad', 'ciudad');

INSERT INTO `blog_tags` (`name`, `slug`) VALUES
('Honduras', 'honduras'),
('Plusvalía', 'plusvalia'),
('Lifestyle', 'lifestyle');

INSERT INTO `developments` (`title`, `slug`, `city`, `location`, `type`, `short_description`, `description`, `cover_image`, `status`, `sort_order`, `is_published`, `meta_title`, `meta_description`) VALUES
('Distrito Lomas', 'distrito-lomas', 'Tegucigalpa', 'Lomas del Guijarro', 'Residencial vertical', 'Torre insignia con amenidades de hotel.', '<p>Desarrollo corporativo-residencial con vistas panorámicas.</p>', NULL, 'En venta', 10, 1, 'Distrito Lomas', 'Torre en Tegucigalpa'),
('Puerto Azul Roatán', 'puerto-azul-roatan', 'Roatán', 'West Bay', 'Frente al mar', 'Desarrollo boutique frente al Caribe.', '<p>Concepto de vida costera y renta vacacional.</p>', NULL, 'Pre-venta', 20, 1, 'Puerto Azul', 'Proyecto en Roatán');

INSERT INTO `projects` (`title`, `slug`, `type`, `city`, `state_region`, `location`, `short_description`, `description`, `price_from`, `currency`, `status`, `cover_image`, `brochure_pdf`, `video_url`, `map_embed`, `featured`, `whatsapp_message`, `visit_cta_label`, `meta_title`, `meta_description`, `development_id`) VALUES
('Mirador del Valle', 'mirador-del-valle', 'Torre residencial', 'Tegucigalpa', 'Francisco Morazán', 'Col. Lomas del Valle', 'Torre de lujo con amenidades panorámicas.', '<p>Mirador del Valle redefine el horizonte capitalino con arquitectura contemporánea y amenidades de primer nivel.</p>', 180000.00, 'USD', 'En venta', NULL, NULL, NULL, NULL, 1, 'Hola, quiero información de Mirador del Valle', 'Agendar visita', 'Mirador del Valle', 'Torre residencial premium en Tegucigalpa.', 1),
('Altura Tower', 'altura-tower', 'Residencial vertical', 'San Pedro Sula', 'Cortés', 'Zona Viva', 'Vistas urbanas y acabados premium.', '<p>Altura Tower conecta la ciudad con espacios amplios y seguridad 24/7.</p>', 195000.00, 'USD', 'En venta', NULL, NULL, NULL, NULL, 1, NULL, 'Agendar visita', 'Altura Tower', 'Residencial vertical en San Pedro Sula.', NULL),
('Valle Verde Residences', 'valle-verde-residences', 'Condominio boutique', 'Valle de Ángeles', 'Francisco Morazán', 'Entrada principal', 'Condominio boutique en clima fresco.', '<p>Valle Verde combina naturaleza y arquitectura contemporánea.</p>', 145000.00, 'USD', 'Pre-venta', NULL, NULL, NULL, NULL, 1, NULL, 'Agendar visita', 'Valle Verde', 'Condominio en Valle de Ángeles.', NULL),
('Marina Bay Roatán', 'marina-bay-roatan', 'Desarrollo frente al mar', 'Roatán', 'Islas de la Bahía', 'West Bay', 'Vida frente al mar con muelle privado.', '<p>Marina Bay ofrece unidades amplias y amenidades náuticas.</p>', 320000.00, 'USD', 'En venta', NULL, NULL, NULL, NULL, 1, NULL, 'Agendar visita', 'Marina Bay', 'Desarrollo frente al mar en Roatán.', 2),
('Torre Nova SPS', 'torre-nova-sps', 'Edificio boutique', 'San Pedro Sula', 'Cortés', 'Centro financiero', 'Edificio boutique de oficinas y residencia.', '<p>Nova integra trabajo y hogar en un solo desarrollo.</p>', 210000.00, 'USD', 'En construcción', NULL, NULL, NULL, NULL, 0, NULL, 'Agendar visita', 'Torre Nova', 'Edificio boutique en SPS.', NULL),
('Costa Serena Tela', 'costa-serena-tela', 'Complejo mixto', 'Tela', 'Atlántida', 'Frente a playa', 'Complejo hotelero-residencial.', '<p>Costa Serena activa la costa norte con uso mixto.</p>', 175000.00, 'USD', 'Pre-venta', NULL, NULL, NULL, NULL, 0, NULL, 'Agendar visita', 'Costa Serena', 'Complejo en Tela.', NULL),
('Ciudadela La Ceiba', 'ciudadela-la-ceiba', 'Residencial horizontal', 'La Ceiba', 'Atlántida', 'Anillo periférico', 'Residencial con áreas verdes.', '<p>Ciudadela prioriza familia y seguridad.</p>', 98000.00, 'USD', 'En venta', NULL, NULL, NULL, NULL, 0, NULL, 'Agendar visita', 'Ciudadela La Ceiba', 'Residencial en La Ceiba.', NULL),
('Metro Mixto TGU', 'metro-mixto-tgu', 'Uso mixto', 'Tegucigalpa', 'Francisco Morazán', 'Boulevard Morazán', 'Torre de uso mixto con retail.', '<p>Metro integra comercio y vivienda urbana.</p>', 165000.00, 'USD', 'En planificación', NULL, NULL, NULL, NULL, 0, NULL, 'Agendar visita', 'Metro Mixto', 'Proyecto de uso mixto.', NULL);

INSERT INTO `project_features` (`project_id`, `label`, `sort_order`) VALUES
(1, 'Piscina infinity', 0),
(1, 'Coworking ejecutivo', 1),
(1, 'Seguridad 24/7', 2),
(2, 'Gimnasio', 0),
(2, 'Rooftop lounge', 1),
(3, 'Senderos naturales', 0),
(4, 'Muelle náutico', 0),
(4, 'Club de playa', 1);

INSERT INTO `blog_posts` (`category_id`, `author_id`, `title`, `slug`, `excerpt`, `body`, `featured_image`, `status`, `published_at`, `meta_title`, `meta_description`) VALUES
(1, 1, 'Inversión inmobiliaria en Honduras: claves 2026', 'inversion-inmobiliaria-honduras-2026', 'Panorama del mercado y oportunidades regionales.', '<p>El mercado hondureño muestra dinamismo en segmentos residenciales premium y proyectos turísticos en la costa norte y las islas.</p><p>La diversificación y la debida diligencia siguen siendo esenciales.</p>', NULL, 'published', NOW(), 'Inversión inmobiliaria Honduras', 'Tendencias y oportunidades.'),
(2, 1, 'Tegucigalpa y su nuevo skyline', 'tegucigalpa-nuevo-skyline', 'Proyectos verticales transforman la capital.', '<p>La capital continúa densificando zonas con buena conectividad y vistas privilegiadas.</p>', NULL, 'published', NOW(), 'Skyline Tegucigalpa', 'Desarrollos verticales.'),
(3, 1, 'Vida costera en Roatán', 'vida-costera-roatan', 'El Caribe hondureño como destino de inversión.', '<p>Roatán combina demanda turística internacional y comunidades locales vibrantes.</p>', NULL, 'published', NOW(), 'Roatán inmobiliario', 'Tendencias en las islas.');

INSERT INTO `blog_post_tags` (`post_id`, `tag_id`) VALUES (1, 1), (1, 2), (2, 1), (3, 1), (3, 3);

INSERT INTO `pages` (`slug`, `title`, `hero_image`, `mission`, `vision`, `values_text`, `history`, `body`, `meta_title`, `meta_description`) VALUES
('nosotros', 'Nosotros', NULL,
 '<p>Desarrollar proyectos sostenibles que eleven la calidad de vida urbana en Honduras.</p>',
 '<p>Ser referencia regional en diseño, ejecución y servicio al cliente inmobiliario.</p>',
 '<p>Integridad, excelencia, innovación y compromiso social.</p>',
 '<p>Lares nace en Tegucigalpa con la convicción de que cada proyecto debe dialogar con su entorno.</p>',
 '<p>Combinamos arquitectura contemporánea, ingeniería rigurosa y una visión humana del espacio.</p>',
 'Nosotros — Lares Inmobiliaria', 'Historia, misión y visión de Lares.'),
('contacto', 'Contacto', NULL, NULL, NULL, NULL, NULL,
 '<p>Escríbanos para agendar visitas, solicitar fichas técnicas o explorar alianzas estratégicas.</p>',
 'Contacto — Lares Inmobiliaria', 'Teléfonos, correo y formulario.');

INSERT INTO `team_members` (`name`, `role_title`, `photo`, `bio`, `linkedin_url`, `email`, `sort_order`, `is_active`) VALUES
('Marcela Hernández', 'Directora General', NULL, 'Lidera la estrategia y las relaciones con inversionistas institucionales.', NULL, 'marcela@lares.hn', 10, 1),
('Carlos Rivera', 'Director de Proyectos', NULL, 'Supervisa planificación, obra y calidad de entrega.', NULL, 'carlos@lares.hn', 20, 1),
('Ana Paz Molina', 'Experiencia de Cliente', NULL, 'Coordina visitas, postventa y comunicación con compradores.', NULL, 'ana@lares.hn', 30, 1);
