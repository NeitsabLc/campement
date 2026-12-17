#!/usr/bin/env python3
"""Vérifier que PHP et Nginx acceptent la taille de document annoncée par l'application.

`StockageDocumentParticipant::TAILLE_MAXIMALE` fixe la taille d'un fichier ; `php.ini` et
Nginx doivent l'accepter, et un envoi groupé admis par Nginx doit l'être aussi par PHP.
Lecture du texte seule, sans lancer Docker.
"""
from pathlib import Path
import re
import unittest

RACINE = Path(__file__).resolve().parents[2]
PHP_INI = RACINE / "docker/php/php.ini"
NGINX = RACINE / "docker/nginx/default.conf"
STOCKAGE = RACINE / "app/src/Service/StockageDocumentParticipant.php"
MO = 1024 * 1024


def lire(fichier, motif):
    valeurs = re.findall(motif, fichier.read_text(encoding="utf-8"), re.M)
    if len(valeurs) != 1:
        raise AssertionError(f"{fichier.name} : une seule valeur attendue pour {motif}, trouvé {valeurs}")
    return int(valeurs[0]) * MO


class TailleDocumentsTest(unittest.TestCase):
    def setUp(self):
        self.application = lire(STOCKAGE, r"TAILLE_MAXIMALE = (\d+) \* 1024 \* 1024;")
        self.fichier = lire(PHP_INI, r"^upload_max_filesize\s*=\s*(\d+)M\s*$")
        self.envoi = lire(PHP_INI, r"^post_max_size\s*=\s*(\d+)M\s*$")
        self.nginx = lire(NGINX, r"^\s*client_max_body_size\s+(\d+)M;")

    def test_php_accepte_la_taille_annoncee(self):
        self.assertEqual(self.fichier, self.application)

    def test_un_envoi_admis_par_nginx_est_admis_par_php(self):
        self.assertGreater(self.envoi, self.fichier)
        self.assertGreaterEqual(self.envoi, self.nginx)


if __name__ == "__main__":
    unittest.main()
