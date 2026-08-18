CREATE TABLE etablissements(
    id SERIAL PRIMARY KEY,
    nomEtablissement VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR (30) UNIQUE NOT NULL,
    etablissement_id int REFERENCES etablissements(id),

);

CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (30) UNIQUE NOT NULL,
    date DATE DEFAULT CURRENT_DATE,
    actif INT DEFAULT 0
);

CREATE TABLE statuts(
    id SERIAL PRIMARY KEY,
    nomStatut VARCHAR (50) NOT NULL
);

CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR (50) NOT NULL
);

CREATE TABLE responsables(
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    telephone VARCHAR(50) NOT NULL
);

CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    dateNaissance DATE NOT NULL,
    matricule VARCHAR (30) UNIQUE NOT NULL,
    statut_id int REFERENCES statuts(id),
    responsable_id int REFERENCES responsables(id)
);


CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
);




CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,etablissements
    prenom VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL,
    role_id INT REFERENCES roles(id)
);


CREATE TABLE transferts(
    id SERIAL PRIMARY KEY,
    typeTransfert(CHECK IN typeTransfert('ENTRANT','SORTANT')),
    etablissement_id INT REFERENCES etablissements(id)
);