const species = {
  "Lion": { image: "felins.png", diet: "Carnivore" },
  "Chimpanzé": { image: "primates.png", diet: "Omnivore" },
  "Aigle": { image: "rapaces.png", diet: "Carnivore" },
  "Otarie": { image: "aquatiques.png", diet: "Piscivore" },
  "Ours": { image: "dashboard-zoo1.jpeg", diet: "Omnivore" }
};
const initial = [
  { id: 1, name: "Nala", species: "Lion", enclosure: "Savane" },
  { id: 2, name: "Milo", species: "Chimpanzé", enclosure: "Primates" },
  { id: 3, name: "Azur", species: "Aigle", enclosure: "Rapaces" },
  { id: 4, name: "Perle", species: "Otarie", enclosure: "Bassin" },
  { id: 5, name: "Oscar", species: "Ours", enclosure: "Forêt" }
];
let animals, cares, sponsors, view = "animals", editing = null, nextId;
const workspace = document.querySelector("#workspace");
const dialog = document.querySelector("#dialog");
const editor = document.querySelector("#editor");
const fields = document.querySelector("#fields");
const title = document.querySelector("#editor-title");

function reset() {
  animals = initial.map(a => ({ ...a }));
  cares = [{ id: 6, animal: 1, nature: "Suivi de routine", date: "2026-12-10" }];
  sponsors = [{ id: 7, animal: 4, level: "Découverte" }];
  nextId = 8;
  view = "animals";
  render();
}
function element(tag, text, className) {
  const node = document.createElement(tag);
  if (text !== undefined) node.textContent = text;
  if (className) node.className = className;
  return node;
}
function action(label, callback, quiet = false) {
  const button = element("button", label, quiet ? "quiet" : "");
  button.type = "button";
  button.addEventListener("click", callback);
  return button;
}
function animalName(id) {
  return animals.find(a => a.id === id)?.name || "Animal";
}
function updateCounts() {
  document.querySelector("#count-animals").textContent = animals.length;
  document.querySelector("#count-cares").textContent = cares.length;
  document.querySelector("#count-sponsors").textContent = sponsors.length;
}
function toolbar(heading, label, callback) {
  const bar = element("div", undefined, "toolbar");
  bar.append(element("h2", heading), action(label, callback));
  workspace.append(bar);
}
function renderAnimals() {
  toolbar("Liste des animaux", "Ajouter un animal", () => openEditor("animal"));
  const filters = element("div", undefined, "filters");
  const search = element("input");
  search.type = "search";
  search.placeholder = "Rechercher un animal";
  search.setAttribute("aria-label", "Rechercher un animal");
  const select = element("select");
  select.setAttribute("aria-label", "Filtrer par espèce");
  for (const name of ["Toutes les espèces", ...Object.keys(species)]) {
    const option = element("option", name);
    option.value = name;
    select.append(option);
  }
  filters.append(search, select);
  const grid = element("div", undefined, "grid");
  function fill() {
    grid.replaceChildren();
    const matches = animals.filter(a =>
      (a.name + " " + a.species + " " + a.enclosure).toLocaleLowerCase("fr").includes(search.value.toLocaleLowerCase("fr")) &&
      (select.value === "Toutes les espèces" || a.species === select.value)
    );
    for (const animal of matches) {
      const card = element("article", undefined, "card");
      const image = element("img");
      image.src = "./images/" + species[animal.species].image;
      image.alt = "Illustration de l’espèce " + animal.species;
      image.loading = "lazy";
      const body = element("div", undefined, "card-body");
      body.append(element("h3", animal.name), element("p", animal.species + " · " + animal.enclosure),
        element("p", "Régime · " + species[animal.species].diet),
        action("Modifier", () => openEditor("animal", animal.id), true));
      card.append(image, body);
      grid.append(card);
    }
    if (!matches.length) grid.append(element("p", "Aucun animal ne correspond à la recherche.", "empty"));
  }
  search.addEventListener("input", fill);
  select.addEventListener("change", fill);
  workspace.append(filters, grid);
  fill();
}
function renderRecords(kind) {
  const isCare = kind === "cares";
  const records = isCare ? cares : sponsors;
  toolbar(isCare ? "Suivi des soins" : "Parrainages", isCare ? "Ajouter un soin" : "Ajouter un parrainage",
    () => openEditor(isCare ? "care" : "sponsor"));
  for (const record of records) {
    const row = element("article", undefined, "row");
    row.append(element("h3", animalName(record.animal)),
      element("p", isCare ? record.nature + " · " + record.date : "Niveau · " + record.level),
      action("Retirer de la démo", () => {
        if (isCare) cares = cares.filter(r => r.id !== record.id);
        else sponsors = sponsors.filter(r => r.id !== record.id);
        render();
      }, true));
    workspace.append(row);
  }
  if (!records.length) workspace.append(element("p", "Aucun élément pour le moment.", "empty"));
}
function render() {
  updateCounts();
  for (const button of document.querySelectorAll("[data-view]")) {
    if (button.dataset.view === view) button.setAttribute("aria-current", "page");
    else button.removeAttribute("aria-current");
  }
  workspace.replaceChildren();
  if (view === "animals") renderAnimals();
  else renderRecords(view);
}
function addField(labelText, name, value, options = null, type = "text") {
  const label = element("label", labelText);
  let input;
  if (options) {
    input = element("select");
    for (const [optionValue, text] of options) {
      const option = element("option", text);
      option.value = String(optionValue);
      input.append(option);
    }
  } else {
    input = element("input");
    input.type = type;
    input.maxLength = 70;
  }
  input.name = name;
  input.required = true;
  if (value !== undefined) input.value = String(value);
  label.append(input);
  fields.append(label);
}
function openEditor(kind, id = null) {
  if (kind !== "animal" && !animals.length) {
    view = "animals";
    render();
    return;
  }
  editing = { kind, id };
  fields.replaceChildren();
  if (kind === "animal") {
    const a = animals.find(item => item.id === id);
    title.textContent = a ? "Modifier un animal" : "Ajouter un animal";
    addField("Nom", "name", a?.name || "");
    addField("Espèce", "species", a?.species || "Lion", Object.keys(species).map(s => [s, s]));
    addField("Enclos", "enclosure", a?.enclosure || "");
  } else {
    title.textContent = kind === "care" ? "Ajouter un soin" : "Ajouter un parrainage";
    addField("Animal", "animal", animals[0].id, animals.map(a => [a.id, a.name + " · " + a.species]));
    if (kind === "care") {
      addField("Nature du soin", "nature", "");
      addField("Date", "date", new Date().toISOString().slice(0, 10), null, "date");
    } else {
      addField("Niveau", "level", "Découverte", ["Découverte", "Soutien", "Partenaire"].map(s => [s, s]));
    }
  }
  dialog.showModal();
}
editor.addEventListener("submit", event => {
  event.preventDefault();
  const data = Object.fromEntries(new FormData(editor));
  if (editing.kind === "animal") {
    const a = { name: data.name.trim(), species: data.species, enclosure: data.enclosure.trim() };
    if (!a.name || !a.enclosure) return;
    if (editing.id !== null) Object.assign(animals.find(item => item.id === editing.id), a);
    else animals.push({ id: nextId++, ...a });
  } else if (editing.kind === "care") {
    cares.push({ id: nextId++, animal: Number(data.animal), nature: data.nature.trim(), date: data.date });
  } else {
    sponsors.push({ id: nextId++, animal: Number(data.animal), level: data.level });
  }
  dialog.close();
  render();
});
document.querySelector("#cancel").addEventListener("click", () => dialog.close());
document.querySelector("#reset").addEventListener("click", reset);
for (const button of document.querySelectorAll("[data-view]")) {
  button.addEventListener("click", () => { view = button.dataset.view; render(); });
}
reset();
