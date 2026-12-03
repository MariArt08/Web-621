--
-- PostgreSQL database dump
--

\restrict FkC9dmyWBJ4VxzmkNWZpwEEL6AgXLayTameQC8ejqYLlDj29dnHeaevPXI3S3Xd

-- Dumped from database version 18.6 (Ubuntu 18.6-0ubuntu0.26.04.1)
-- Dumped by pg_dump version 18.6 (Ubuntu 18.6-0ubuntu0.26.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: fincas; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.fincas VALUES (1, 'Finca Piña Norte', 'FIN-001', 'San Carlos, Alajuela', 100.00, true, '2026-12-03', '2026-12-03 15:57:20', '2026-12-03 15:57:20', NULL);


--
-- Data for Name: lotes; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.lotes VALUES (1, 1, 'LOT-001', 'Lote A', 50.00, true, '2026-12-03 15:58:45', '2026-12-03 15:58:45', NULL);
INSERT INTO public.lotes VALUES (2, 1, 'LOT-002', 'Lote B', 30.00, true, '2026-12-03 16:35:22', '2026-12-03 16:35:22', NULL);


--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.roles VALUES (1, 'admin', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.roles VALUES (2, 'supervisor', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.roles VALUES (3, 'tecnico', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.roles VALUES (4, 'consulta', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');


--
-- Data for Name: model_has_roles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.model_has_roles VALUES (1, 'App\Models\User', 1);


--
-- Data for Name: permissions; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.permissions VALUES (1, 'fincas.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (2, 'lotes.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (3, 'secciones.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (4, 'areas.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (5, 'etapas.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (6, 'unidades.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (7, 'reportes.ver', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');
INSERT INTO public.permissions VALUES (8, 'usuarios.gestionar', 'web', '2026-12-03 15:42:41', '2026-12-03 15:42:41');


--
-- Data for Name: role_has_permissions; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.role_has_permissions VALUES (1, 1);
INSERT INTO public.role_has_permissions VALUES (2, 1);
INSERT INTO public.role_has_permissions VALUES (3, 1);
INSERT INTO public.role_has_permissions VALUES (4, 1);
INSERT INTO public.role_has_permissions VALUES (5, 1);
INSERT INTO public.role_has_permissions VALUES (6, 1);
INSERT INTO public.role_has_permissions VALUES (7, 1);
INSERT INTO public.role_has_permissions VALUES (8, 1);
INSERT INTO public.role_has_permissions VALUES (1, 2);
INSERT INTO public.role_has_permissions VALUES (2, 2);
INSERT INTO public.role_has_permissions VALUES (3, 2);
INSERT INTO public.role_has_permissions VALUES (4, 2);
INSERT INTO public.role_has_permissions VALUES (5, 2);
INSERT INTO public.role_has_permissions VALUES (6, 2);
INSERT INTO public.role_has_permissions VALUES (7, 2);
INSERT INTO public.role_has_permissions VALUES (3, 3);
INSERT INTO public.role_has_permissions VALUES (4, 3);
INSERT INTO public.role_has_permissions VALUES (6, 3);
INSERT INTO public.role_has_permissions VALUES (7, 3);
INSERT INTO public.role_has_permissions VALUES (7, 4);


--
-- Data for Name: secciones; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.secciones VALUES (1, 1, 'SEC-001', 'Sección Norte Actualizada', 12.00, 'preparada', '2026-12-03', '2026-12-03 15:59:52', '2026-12-03 16:13:15', '2026-12-03 16:13:15');
INSERT INTO public.secciones VALUES (2, 1, 'SEC-A', 'Sección A', 10.00, 'preparada', '2026-12-03', '2026-12-03 16:36:23', '2026-12-03 16:36:23', NULL);
INSERT INTO public.secciones VALUES (3, 1, 'SEC-B', 'Sección B', 10.00, 'sembrada', '2026-12-03', '2026-12-03 16:36:36', '2026-12-03 16:36:36', NULL);
INSERT INTO public.secciones VALUES (4, 2, 'SEC-C', 'Sección C', 10.00, 'sin_preparar', '2026-12-03', '2026-12-03 16:36:43', '2026-12-03 16:36:43', NULL);


--
-- Data for Name: seccion_areas; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.seccion_areas VALUES (1, 1, 4.00, 3.00, 2.00, 1.00, '2026-12-03 15:59:52', '2026-12-03 16:07:58');
INSERT INTO public.seccion_areas VALUES (2, 2, 0.00, 0.00, 0.00, 0.00, '2026-12-03 16:36:23', '2026-12-03 16:36:23');
INSERT INTO public.seccion_areas VALUES (3, 3, 0.00, 0.00, 0.00, 0.00, '2026-12-03 16:36:36', '2026-12-03 16:36:36');
INSERT INTO public.seccion_areas VALUES (4, 4, 0.00, 0.00, 0.00, 0.00, '2026-12-03 16:36:43', '2026-12-03 16:36:43');


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.users VALUES (1, 'Administrador', 'admin@pinaapi.com', NULL, '$2y$12$VicVf9MqjdUBcWvw4do5IO5LtMzst8qxZytf7vNn8xpgGE/HkSXMi', NULL, '2026-12-03 15:42:41', '2026-12-03 15:42:41');


--
-- Name: fincas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.fincas_id_seq', 1, true);


--
-- Name: lotes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.lotes_id_seq', 2, true);


--
-- Name: permissions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.permissions_id_seq', 8, true);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roles_id_seq', 4, true);


--
-- Name: seccion_areas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.seccion_areas_id_seq', 4, true);


--
-- Name: secciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.secciones_id_seq', 4, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 1, true);


--
-- PostgreSQL database dump complete
--

\unrestrict FkC9dmyWBJ4VxzmkNWZpwEEL6AgXLayTameQC8ejqYLlDj29dnHeaevPXI3S3Xd

