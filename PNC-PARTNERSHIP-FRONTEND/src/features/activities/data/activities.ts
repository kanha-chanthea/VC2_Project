import type { ActivityData } from "../api/activity.api"

export const seedActivities: ActivityData[] = [
  {
    id: 1,
    partner_id: 1,
    activity_type: ["Workshop"],
    title: "Digital Skills Training for Youth",
    activity_date: "2026-06-15",
    location: "PNC Campus, Phnom Penh",
    description:
      "A two-day workshop introducing digital literacy and basic programming to underprivileged youth in partnership with PNC.",
    created_by: 1,
    created_at: "2026-05-20T08:00:00Z",
    updated_at: "2026-06-16T17:00:00Z",
    partner: {
      id: 1,
      partner_name: "PNC Partnership",
    },
    creator: {
      id: 1,
      name: "Admin User",
    },
  },
  {
    id: 2,
    partner_id: 2,
    activity_type: ["Meeting", "Networking Event"],
    title: "Strategic Partnership Planning Session",
    activity_date: "2026-05-28",
    location: "TechHub Office, Phnom Penh",
    description:
      "Quarterly strategic meeting to align partnership goals, review KPIs, and plan the next quarter's joint initiatives.",
    created_by: 1,
    created_at: "2026-05-22T10:00:00Z",
    updated_at: "2026-05-28T13:00:00Z",
    partner: {
      id: 2,
      partner_name: "TechHub Cambodia",
    },
    creator: {
      id: 1,
      name: "Admin User",
    },
  },
  {
    id: 3,
    partner_id: 3,
    activity_type: ["Company Visit", "Industry Project"],
    title: "Company Visit to Smart Axiata",
    activity_date: "2026-04-10",
    location: "Smart Axiata HQ, Phnom Penh",
    description:
      "Students and faculty visited Smart Axiata headquarters to explore real-world telecom operations and network infrastructure.",
    created_by: 2,
    created_at: "2026-04-01T09:00:00Z",
    updated_at: "2026-04-10T16:00:00Z",
    partner: {
      id: 3,
      partner_name: "Smart Axiata",
    },
    creator: {
      id: 2,
      name: "Sokha Doeung",
    },
  },
  {
    id: 4,
    partner_id: 4,
    activity_type: ["Bootcamp", "Technical Training"],
    title: "Cybersecurity Awareness Bootcamp",
    activity_date: "2026-07-22",
    location: "Institute of Technology, Siem Reap",
    description:
      "An intensive bootcamp covering ethical hacking, network security, and data protection best practices for IT students.",
    created_by: 2,
    created_at: "2026-06-30T11:00:00Z",
    updated_at: "2026-07-23T18:00:00Z",
    partner: {
      id: 4,
      partner_name: "Siem Reap Tech Academy",
    },
    creator: {
      id: 2,
      name: "Sokha Doeung",
    },
  },
  {
    id: 5,
    partner_id: 5,
    activity_type: ["Meeting", "Proposal Development"],
    title: "Year-End Partnership Review",
    activity_date: "2026-12-05",
    location: "Conference Room A, MoEYS Building",
    description:
      "Annual review meeting with the Ministry of Education to evaluate educational partnership outcomes and renew MoUs.",
    created_by: 1,
    created_at: "2026-11-20T07:00:00Z",
    updated_at: "2026-12-05T12:00:00Z",
    partner: {
      id: 5,
      partner_name: "MoEYS Cambodia",
    },
    creator: {
      id: 1,
      name: "Admin User",
    },
  },
  {
    id: 6,
    partner_id: 6,
    activity_type: ["Technical Training", "Workshop"],
    title: "Mobile App Development with Flutter",
    activity_date: "2026-08-12",
    location: "Sabay Digital Center, Phnom Penh",
    description:
      "Hands-on workshop teaching participants how to build cross-platform mobile applications using Flutter and Dart.",
    created_by: 3,
    created_at: "2026-07-25T09:30:00Z",
    updated_at: "2026-08-13T17:30:00Z",
    partner: {
      id: 6,
      partner_name: "Sabay Digital",
    },
    creator: {
      id: 3,
      name: "Vannak Phal",
    },
  },
  {
    id: 7,
    partner_id: 7,
    activity_type: ["Industry Project", "Company Visit"],
    title: "Industry Visit to NagaWorld IT Division",
    activity_date: "2026-03-18",
    location: "NagaWorld, Phnom Penh",
    description:
      "A guided tour of the IT infrastructure and data center operations at NagaWorld, showcasing enterprise-level technology management.",
    created_by: 3,
    created_at: "2026-03-05T08:00:00Z",
    updated_at: "2026-03-18T15:00:00Z",
    partner: {
      id: 7,
      partner_name: "NagaWorld",
    },
    creator: {
      id: 3,
      name: "Vannak Phal",
    },
  },
  {
    id: 8,
    partner_id: 8,
    activity_type: ["Career Talk", "Mentorship Session"],
    title: "Curriculum Alignment Discussion",
    activity_date: "2026-09-02",
    location: "RUPP Campus, Phnom Penh",
    description:
      "Meeting with Royal University of Phnom Penh faculty to align industry certification programs with current academic curriculum.",
    created_by: 1,
    created_at: "2026-08-20T10:00:00Z",
    updated_at: "2026-09-02T12:00:00Z",
    partner: {
      id: 8,
      partner_name: "Royal University of Phnom Penh",
    },
    creator: {
      id: 1,
      name: "Admin User",
    },
  },
  {
    id: 9,
    partner_id: 9,
    activity_type: ["External Workshop", "Bootcamp"],
    title: "AI & Machine Learning Introduction",
    activity_date: "2026-10-20",
    location: "Khan Digital Lab, Battambang",
    description:
      "An introductory workshop on artificial intelligence and machine learning concepts, featuring hands-on exercises with Python and TensorFlow.",
    created_by: 2,
    created_at: "2026-09-28T07:00:00Z",
    updated_at: "2026-10-21T17:00:00Z",
    partner: {
      id: 9,
      partner_name: "Khan Digital Solutions",
    },
    creator: {
      id: 2,
      name: "Sokha Doeung",
    },
  },
  {
    id: 10,
    partner_id: 10,
    activity_type: ["Networking Event", "Recruitment Event"],
    title: "Community Outreach Program Planning",
    activity_date: "2026-11-15",
    location: "Wing HQ, Phnom Penh",
    description:
      "Planning session to coordinate a joint community outreach program focused on digital financial literacy for rural communities.",
    created_by: 3,
    created_at: "2026-11-01T09:00:00Z",
    updated_at: "2026-11-15T14:00:00Z",
    partner: {
      id: 10,
      partner_name: "Wing Bank Cambodia",
    },
    creator: {
      id: 3,
      name: "Vannak Phal",
    },
  },
]
