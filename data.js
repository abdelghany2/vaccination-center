// Mock data for UI preview - converted from TypeScript mockData.ts

const mockCities = [
  { id: "1", name: "New York" },
  { id: "2", name: "Los Angeles" },
  { id: "3", name: "Chicago" },
  { id: "4", name: "Houston" },
  { id: "5", name: "Phoenix" }
];

const mockVaccines = [
  {
    id: "1",
    name: "COVID-19",
    manufacturer: "Pfizer",
    doses: 2,
    interval: 21,
    description: "mRNA vaccine for COVID-19 protection"
  },
  {
    id: "2",
    name: "Influenza",
    manufacturer: "Moderna",
    doses: 1,
    interval: 0,
    description: "Annual flu vaccination"
  },
  {
    id: "3",
    name: "MMR",
    manufacturer: "Merck",
    doses: 2,
    interval: 28,
    description: "Measles, Mumps, Rubella protection"
  },
  {
    id: "4",
    name: "Polio",
    manufacturer: "GSK",
    doses: 3,
    interval: 30,
    description: "Poliomyelitis vaccination"
  }
];

const mockCenters = [
  {
    id: "1",
    name: "Central Health Clinic",
    address: "123 Main St, New York, NY",
    city_id: "1",
    phone: "(555) 123-4567",
    email: "central@clinic.com",
    capacity: 100
  },
  {
    id: "2",
    name: "West Side Medical Center",
    address: "456 Oak Ave, Los Angeles, CA",
    city_id: "2",
    phone: "(555) 234-5678",
    email: "west@medical.com",
    capacity: 150
  },
  {
    id: "3",
    name: "Downtown Vaccination Hub",
    address: "789 Elm St, Chicago, IL",
    city_id: "3",
    phone: "(555) 345-6789",
    email: "downtown@hub.com",
    capacity: 200
  }
];

const mockVaccinationCenters = mockCenters;

const mockEndUsers = [
  {
    id: "1",
    full_name: "John Doe",
    national_id: "123456789",
    email: "john@example.com",
    phone_number: "555-1111",
    age: 35
  },
  {
    id: "2",
    full_name: "Jane Smith",
    national_id: "987654321",
    email: "jane@example.com",
    phone_number: "555-2222",
    age: 28
  },
  {
    id: "3",
    full_name: "Bob Johnson",
    national_id: "456789123",
    email: "bob@example.com",
    phone_number: "555-3333",
    age: 45
  }
];

const mockReservations = [
  {
    id: "1",
    user_id: "1",
    user_name: "John Doe",
    vaccine_id: "1",
    vaccine_name: "COVID-19",
    center_id: "1",
    center_name: "Central Health Clinic",
    reservation_date: "2024-12-20",
    reservation_time: "10:00 AM",
    status: "pending",
    dose_number: 1,
    certificate_uploaded: false
  },
  {
    id: "2",
    user_id: "2",
    user_name: "Jane Smith",
    vaccine_id: "2",
    vaccine_name: "Influenza",
    center_id: "2",
    center_name: "West Side Medical Center",
    reservation_date: "2024-12-21",
    reservation_time: "02:00 PM",
    status: "completed",
    dose_number: 1,
    certificate_uploaded: false
  },
  {
    id: "3",
    user_id: "3",
    user_name: "Bob Johnson",
    vaccine_id: "3",
    vaccine_name: "MMR",
    center_id: "3",
    center_name: "Downtown Vaccination Hub",
    reservation_date: "2024-12-22",
    reservation_time: "11:30 AM",
    status: "cancelled",
    dose_number: 1,
    certificate_uploaded: false
  }
];

// Helper functions to find data by ID
function getCityById(id) {
  return mockCities.find(city => city.id === id);
}

function getVaccineById(id) {
  return mockVaccines.find(vaccine => vaccine.id === id);
}

function getCenterById(id) {
  return mockCenters.find(center => center.id === id);
}

function getUserById(id) {
  return mockEndUsers.find(user => user.id === id);
}

function getReservationById(id) {
  return mockReservations.find(reservation => reservation.id === id);
}
