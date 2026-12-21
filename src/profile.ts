export const profiles = {
  LinkedIn: 'https://www.linkedin.com/in/mikhail-polivakha-7995571ab/',
  X: 'https://x.com/mpolivaha',
  GitHub: 'https://github.com/mipo256',
};

export const bio = "Mikhail Polivakha is a Java engineer, Spring Data contributor, and founder and CEO of Axelix Labs. He has spoken at Spring I/O Barcelona and Devoxx Belgium and writes for Baeldung and Foojay.";

export const talks = [
  {
    title: 'Spring Data JDBC – Taming the Beast',
    event: 'Spring I/O',
    place: 'Barcelona · 2026',
    id: 'qxrGs5p5PXI',
    duration: '42:59',
    description: 'What happens when the requirements outgrow your aggregate? I evolve a Spring Data JDBC model one change at a time and trace the impact on the SQL it generates.',
    source: 'https://2026.springio.net/sessions/spring-data-jdbc-taming-the-beast/',
  },
  {
    title: 'The Ultimate Showdown of Database Migration Tools',
    event: 'Devoxx',
    place: 'Antwerp · 2025',
    id: 'Ro-zZPkizas',
    duration: '51:53',
    description: 'Pasha Finkelshteyn and I compare Flyway and Liquibase, from writing the first migration to rolling back a release.',
    source: 'https://devoxx.com/speaker/mikhail-polivakha',
  },
  {
    title: 'Solving the Challenges of Java Ecosystems in the AI World',
    event: 'Virtual JUG',
    place: 'Online · 2026',
    id: 'fHl9OMLe7Lg',
    duration: '1:11:03',
    description: 'How can a team keep up with code review as AI tools generate more changes? I show how Axelix helps spot recurring problems across Spring Boot services.',
    source: 'https://luma.com/ujtlzgu2',
  },
];

export const navigation = [
  { slug: 'talks', label: 'Talks' },
  { slug: 'open-source', label: 'Open source' },
  { slug: 'writing', label: 'Writing' },
  { slug: 'about', label: 'About' },
];
