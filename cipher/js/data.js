// Static examples for the frontend preview.
const CIPHER_DATA = {
  users: [
    { codename: "admin", fullName: "System Administrator", email: "admin@cipher.local", role: "admin", status: "Active", xp: 0, coins: 100 },
    { codename: "0xK3Y_N0D3", fullName: "Demo Agent", email: "demo@cipher.local", role: "user", status: "Active", xp: 50, coins: 115 },
    { codename: "zero_alex", fullName: "Alex Wright", email: "a.wright@university.edu", role: "user", status: "Active", xp: 2450, coins: 100 },
    { codename: "u21_raskar", fullName: "Priya Raskar", email: "p.raskar@cs.edu", role: "user", status: "Active", xp: 2180, coins: 100 },
    { codename: "byte_runner", fullName: "Maya Vance", email: "m.vance@tech.edu", role: "user", status: "Active", xp: 1940, coins: 100 },
    { codename: "syn_ack", fullName: "Evan Cole", email: "e.cole@university.edu", role: "user", status: "Active", xp: 120, coins: 100 },
    { codename: "shadow_byte", fullName: "Temp Mail", email: "temp_mail_88@proton.me", role: "user", status: "Locked", xp: 0, coins: 100 },
    { codename: "staff_admin", fullName: "Staff Admin", email: "admin@cipher.platform", role: "user", status: "Active", xp: 0, coins: 100 },
    { codename: "null_pointer", fullName: "Null Pointer", email: "null@cipher.local", role: "user", status: "Active", xp: 420, coins: 100 },
    { codename: "vector_echo", fullName: "Vector Echo", email: "vector@cipher.local", role: "user", status: "Active", xp: 310, coins: 100 },
    { codename: "cipher_novice", fullName: "Cipher Novice", email: "novice@cipher.local", role: "user", status: "Active", xp: 180, coins: 100 }
  ],

  logs: [
    { time: "2026-05-01T10:20:00Z", agent: "0xK3Y_N0D3", event: "Mission Solved", missionId: "C-101", details: "Caesar's First Shift", xp: 50, coins: 15 },
    { time: "2026-05-01T10:15:00Z", agent: "0xK3Y_N0D3", event: "Mission Failed", details: "Caesar's First Shift", xp: 0, coins: 0 }
  ],

  missions: [
    {
      id: "C-101",
      title: "Caesar's First Shift",
      subtitle: "Affine & modular shift vectors",
      category: "Cryptography",
      difficulty: "Easy",
      xp: 50,
      coins: 15,
      description: "An intercepted communication contains an encoded string that was rotated using a simple substitution cipher. Analyze the ciphertext below and determine the original plaintext message.",
      payload: "KHOOR ZRUOG - WKLV LV D WHVW PHVVDJH",
      hint: "Each letter was moved forward by the same small number of places in the alphabet."
    },
    {
      id: "B-204",
      title: "Header Traversal Injection",
      subtitle: "CRLF protocol desynchronization",
      category: "Web Security",
      difficulty: "Medium",
      xp: 120,
      coins: 40
    },
    {
      id: "L-302",
      title: "Boolean Satisfiability Gate",
      subtitle: "3-CNF formula solver & truth tables",
      category: "Logic",
      difficulty: "Medium",
      xp: 150,
      coins: 45
    },
    {
      id: "R-410",
      title: "ARM Thumb Disassembly Trace",
      subtitle: "Dynamic binary instrumentation & registers",
      category: "Reverse Engineering",
      difficulty: "Hard",
      xp: 280,
      coins: 90
    },
    {
      id: "F-108",
      title: "Pcap DNS Exfiltration Stream",
      subtitle: "Base32 tunnel payload reconstruction",
      category: "Forensics",
      difficulty: "Easy",
      xp: 60,
      coins: 20
    },
    {
      id: "C-105",
      title: "Vigenère Polyalphabetic Stream",
      subtitle: "Kasiski examination & index of coincidence",
      category: "Cryptography",
      difficulty: "Medium",
      xp: 140,
      coins: 35
    },
    {
      id: "W-202",
      title: "Cookie Tampering & Deserialization",
      subtitle: "Python pickle gadget chains execution",
      category: "Web Security",
      difficulty: "Hard",
      xp: 250,
      coins: 80
    },
    {
      id: "L-305",
      title: "Finite State Machine Reachability",
      subtitle: "NFA to DFA state minimization",
      category: "Logic",
      difficulty: "Easy",
      xp: 75,
      coins: 25
    }
  ],

  bounties: [
    {
      id: 1,
      title: "SQLite blind injection payload",
      postedBy: "byte_runner",
      reward: 120,
      status: "open",
      description: "Find a working blind SQLite injection payload against the lab endpoint and document the extraction steps."
    },
    {
      id: 2,
      title: "State machine minimizer optimization",
      postedBy: "zero_alex",
      reward: 80,
      status: "open",
      description: "Optimize the state machine minimizer and submit the smallest equivalent DFA."
    },
    {
      id: 3,
      title: "Deobfuscate MIPS shellcode sample",
      postedBy: "staff_admin",
      reward: 150,
      status: "open",
      description: "Deobfuscate the provided MIPS shellcode sample and explain its behaviour."
    },
    {
      id: 4,
      title: "Truncated hash collision solver",
      postedBy: "vector_echo",
      reward: 100,
      status: "open",
      description: "Build a collision for the truncated hash variant used in the warm-up service."
    },
    {
      id: 5,
      title: "SHA-1 near-collision test vector",
      postedBy: "u21_raskar",
      reward: 200,
      status: "claimed",
      description: "Provide a near-collision test vector for the legacy SHA-1 checker."
    }
  ],

  shop: [
    {
      id: 1,
      name: "Ghost Protocol",
      effect: "Hide your activity and solve attempts from public logs for 24 hours.",
      price: 40
    },
    {
      id: 2,
      name: "Mission Skip",
      effect: "Unlock the next mission without completing the prerequisite challenge.",
      price: 50
    },
    {
      id: 3,
      name: "XP Boost",
      effect: "Earn 25% bonus XP on your next three verified mission solves.",
      price: 30
    },
    {
      id: 4,
      name: "Bounty Rush",
      effect: "Reduce cool-down time between consecutive bounty submissions.",
      price: 25
    }
  ]
};

const previewAgent = CIPHER_DATA.users.find(user => user.codename === "0xK3Y_N0D3");
const rankedUsers = CIPHER_DATA.users.slice().sort((a, b) => b.xp - a.xp);
const previewSolves = CIPHER_DATA.logs
  .filter(entry => entry.agent === previewAgent.codename && entry.event === "Mission Solved")
  .map(entry => CIPHER_DATA.missions.find(mission => mission.id === entry.missionId))
  .filter(Boolean);
