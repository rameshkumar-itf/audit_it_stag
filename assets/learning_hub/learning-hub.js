function baseurl() {
  var base = window.location;

  if (base.host == "localhost") {
    return "https://" + base.host + "/audit_it/";
  } else {
    return "https://" + base.host + "/";
  }
}

/* Hard-coded microlearning content. Configure course media in learning-hub-media.js. */
function getPSANVideo(url) {
  if (!url) return { youtubeId: "", vimeoId: "", videoUrl: "" };
  const link = new URL(url, document.baseURI);
  const host = link.hostname.replace(/^(www\.|m\.)/, "");
  /* Vimeo: vimeo.com/ID or player.vimeo.com/video/ID */
  const vimeoId =
    host === "vimeo.com" || host === "player.vimeo.com"
      ? link.pathname.match(/(?:^|\/)(\d+)(?:\/|$)/)?.[1] || ""
      : "";
  if (vimeoId) return { youtubeId: "", vimeoId, videoUrl: url };
  const youtubeId =
    host === "youtu.be"
      ? link.pathname.split("/")[1]
      : host === "youtube.com" || host === "youtube-nocookie.com"
        ? link.searchParams.get("v") ||
          link.pathname.match(/^\/(?:embed|shorts|live)\/([^/]+)/)?.[1]
        : "";
  return { youtubeId: youtubeId || "", vimeoId: "", videoUrl: url };
}
function createPIRBCourse(induction = false) {

  let courseDisabled = false;

  const definitions = [
    [
      "Start with the finding",
      [
        "Read the numbered finding.",
        "Read the Professional Note for context.",
        "Check the Action/Response Required section.",
        "Use the finding number when asking a question.",
      ],
    ],
    [
      "Understand the notice",
      [
        "A cautionary notice is for your attention.",
        "Read the response requested for each disclosure.",
        "Corrective actions request action and evidence.",
        "The notice badge identifies the response type.",
      ],
    ],
    [
      "Plan your response",
      [
        "Read the requested action before starting.",
        "Check the response due date.",
        "Ask your auditor if the request is unclear.",
        "Keep the conversation linked to the finding.",
      ],
    ],
    [
      "Capture useful evidence",
      [
        "Show the relevant part of the installation.",
        "Keep photographs clear and in focus.",
        "Include enough context to identify the item.",
        "Choose evidence that relates to the finding.",
      ],
    ],
    [
      "Submit your response",
      [
        "Attach evidence to the relevant finding.",
        "Check the files before submitting.",
        "Confirm completion only when the action is complete.",
        "Submit your response for auditor review.",
      ],
    ],
    [
      "Follow the review",
      [
        "The auditor reviews submitted evidence.",
        "Check for feedback in the audit conversation.",
        "Provide further information if requested.",
        "Submitted does not automatically mean cleared.",
      ],
    ],
    [
      "Understand the outcome",
      [
        "Read the final review report.",
        "Check the status of every numbered finding.",
        "Closed does not always mean every item was resolved.",
        "Keep the report as a record of the review.",
      ],
    ],
  ];
  if (induction) definitions.splice(4);
  else
    definitions.splice(
      0,
      definitions.length,
      ...[
        "Welcome to the PSAN Course",
        "Why Professional Disclosure Matters",
        "Understanding Your Professional Responsibilities",
        "From NCN to PSAN",
        "Understanding the PSAN",
        "PSAN and Insurance Work",
        "Having the Conversation with Your Client",
        "PSAN Demo",
        "Course recap",
        "Final Assessment",
      ].map((title) => [
        title,
        Array(4).fill("Course content for this module will be added here."),
      ]),
    );
  const media = window.PIRBLearningMedia?.psan;
  const defaultVideo =
    media?.defaultVideo || "https://www.youtube.com/watch?v=1FYzcmleZ5U";
  const courseImage =
    media?.image ||
    baseurl() +
      "assets/learning_hub/assets/demo-installations/water-heater.jpg";
  const courseImageAlt =
    media?.imageAlt ?? "Water heater installation and pipework";
  const lessons = definitions.map(([title, points], i) => ({
    id: "block-" + (i + 1),
    title,
    points,
    ...getPSANVideo(
      !induction && (i < 7 || i === 8)
        ? media?.moduleVideos?.["block-" + (i + 1)] || defaultVideo
        : "",
    ),
    questions: points.map((point, n) => ({
      prompt: [
        "Which statement is correct?",
        "What should you remember?",
        "Which approach should you follow?",
        "Choose the correct statement.",
      ][n],
      options: [
        point,
        "Skip this step and assume everything is complete.",
        "This step is never relevant to a review.",
      ],
      correct: 0,
    })),
  }));
  if (!induction)
    lessons[0].questions = [
      {
        prompt:
          "According to the course, which principle should guide a plumber when identifying and disclosing plumbing conditions?",
        options: [
          "Business opportunity should always be considered first",
          "Professional obligation comes first, supported by trust and protection. Business opportunity is secondary.",
          "Client satisfaction should take priority over professional responsibilities",
          "Additional repair work should be recommended before explaining the findings",
        ],
        correct: 1,
      },
      {
        prompt:
          "Why is it important for plumbers to understand the PSAN before issuing one?",
        options: [
          "It allows plumbers to approve any installation without following other requirements",
          "It teaches plumbers how to submit insurance claims on behalf of clients",
          "It helps ensure plumbers understand PSAN’s purpose and the professional responsibilities involved in using it",
          "It removes the need for plumbers to explain plumbing conditions to clients",
        ],
        correct: 2,
      },
      {
        prompt: "What should a plumber understand by the end of this course?",
        options: [
          "Why disclosure matters, what PSAN is, and how to communicate relevant findings to clients",
          "How to complete a full plumbing audit of every property they visit",
          "How to guarantee that an insurer will approve and pay for additional work",
          "How to make every disclosed condition result in further paid repairs",
        ],
        correct: 0,
      },
      {
        prompt: "Which statement best describes the purpose of PSAN?",
        options: [
          "It is a system for generating invoices and processing client payments",
          "It automatically approves or certifies all plumbing installations",
          "It requires plumbers to inspect every part of a property on every visit",
          "It supports the professional recording and communication of relevant plumbing conditions",
        ],
        correct: 3,
      },
    ];
  if (!induction)
    lessons[1].questions = [
      {
        prompt:
          "Which of the following best describes the purpose of professional disclosure as explained in the video?",
        options: [
          "To recognise relevant conditions, communicate them appropriately, and provide the client with information to decide what happens next",
          "To create a formal administrative record without requiring further communication",
          "To identify as many additional plumbing problems as possible to increase business opportunities",
          "To ensure that the client agrees to all repairs recommended by the plumber",
        ],
        correct: 0,
      },
      {
        prompt:
          "How can a clear written record of a disclosed plumbing condition help protect the plumber?",
        options: [
          "It automatically transfers all responsibility for the plumbing system to the client",
          "It removes the need for the plumber to explain the condition to the client",
          "It guarantees that the plumber cannot be held responsible for any future plumbing problems",
          "It helps distinguish pre-existing conditions from the work the plumber was engaged to perform and records what was communicated",
        ],
        correct: 3,
      },
      {
        prompt:
          "According to the video, why is the original scope of work not the only consideration when identifying plumbing conditions?",
        options: [
          "Because the plumber must inspect and repair every component of the plumbing system during every visit",
          "Because relevant plumbing conditions observed outside the original scope should still be brought to the client’s attention.",
          "Because the original scope of work becomes invalid when another condition is discovered",
          "Because identifying any additional condition automatically requires a new contract",
        ],
        correct: 1,
      },
      {
        prompt:
          "Why does a professional plumber have a responsibility to communicate relevant plumbing conditions to a client?",
        options: [
          "Because every plumbing condition must result in additional work",
          "Because the client is expected to understand all technical plumbing requirements without assistance",
          "Because the plumber has the technical knowledge to recognise conditions that the client may not understand or be aware of",
          "Because the plumber is automatically responsible for repairing every problem identified at a property",
        ],
        correct: 2,
      },
    ];
  if (!induction)
    lessons[2].questions = [
      {
        prompt:
          "What does the video explain about the limits of a plumber’s professional accountability?",
        options: [
          "Plumbers must search for every possible defect whenever they enter a property",
          "Plumbers are responsible for all plumbing conditions at a property once they begin work",
          "Plumbers should communicate what they have reasonably identified and what falls within their professional knowledge",
          "Plumbers should only communicate conditions that the client specifically asks them to investigate",
        ],
        correct: 2,
      },
      {
        prompt:
          "According to the video, what must a professional plumber understand about the laws, regulations, standards and local requirements governing their work?",
        options: [
          "That compliance requirements only matter when a Certificate of Compliance is being issued",
          "That the client is responsible for identifying which regulations and standards apply",
          "That all plumbing work is governed by exactly the same requirements regardless of the installation",
          "Which requirements apply to the work being performed and when observed conditions need to be acted on, recorded or disclosed",
        ],
        correct: 3,
      },
      {
        prompt:
          "An insurance company authorises payment for a damaged geyser replacement. During the work, the plumber notices another existing plumbing problem that is not covered by the approved claim. What is the correct approach?",
        options: [
          "Appropriately inform the client about the problem, recognising that payment responsibility and disclosure are separate matters",
          "Include the additional repairs in the insurance claim without further approval",
          "Inform the client only if the insurance company agrees to pay for the additional repairs",
          "Ignore the additional problem because the insurer has not authorised payment",
        ],
        correct: 0,
      },
      {
        prompt:
          "Which of the following are examples of requirements a plumber may need to consider when carrying out plumbing work?",
        options: [
          "Only the client’s personal preferences",
          "Applicable SANS standards, municipal by-laws, health and safety requirements, and consumer protection obligations",
          "Only the terms of a manufacturer’s product warranty",
          "Only the insurer’s approval and payment requirements",
        ],
        correct: 1,
      },
    ];
  if (!induction)
    lessons[3].questions = [
      {
        prompt:
          "What was the original purpose of the Non-Conformance Notice (NCN), as explained in the video?",
        options: [
          "To provide plumbers with a formal quotation for additional repairs",
          "To conduct a complete audit of every plumbing system at a property",
          "To replace the Certificate of Compliance for all plumbing installations",
          "To record non-compliance identified in plumbing systems",
        ],
        correct: 3,
      },
      {
        prompt:
          "Why was issuing an NCN often particularly challenging during insurance-related plumbing work?",
        options: [
          "Because clients were not permitted to receive information about existing plumbing conditions",
          "Because NCNs could not be used when insurance companies were involved",
          "Because insurance companies required plumbers to repair every plumbing defect before completing the approved job",
          "Because a client might expect the insurer to pay for an additional condition, leaving the plumber caught between the client and insurer if payment was refused",
        ],
        correct: 3,
      },
      {
        prompt:
          "A plumber identifies an important plumbing condition while completing an unrelated repair. According to the video, which statement best describes the intended purpose of PSAN?",
        options: [
          "It provides a professional record of what was observed and communicated without turning the job into a full audit or quotation",
          "It serves as a quotation for correcting all conditions that have been identified",
          "It requires the plumber to inspect every plumbing installation on the property",
          "It automatically authorises the plumber to carry out additional repairs",
        ],
        correct: 0,
      },
      {
        prompt:
          "What is the main change in approach that PIRB wants to achieve by moving from NCN to PSAN?",
        options: [
          "To require a full plumbing audit whenever a plumber visits a property",
          "To remove the need for plumbers to communicate plumbing conditions to their clients",
          "To shift the focus from simply identifying non-compliance towards professionally assessing, explaining and recording relevant plumbing conditions",
          "To make identifying plumbing defects the primary way for plumbers to generate additional income",
        ],
        correct: 2,
      },
    ];
  if (!induction)
    lessons[4].questions = [
      {
        prompt: "Why does PIRB normally charge a fee for issuing a PSAN?",
        options: [
          "Because the fee supports a numbered, verifiable PIRB document and the systems, support and oversight behind it",
          "Because every PSAN automatically includes a complete property inspection",
          "Because paying for a PSAN automatically authorises repairs",
          "Because PSAN replaces every other PIRB document",
        ],
        correct: 0,
      },
      {
        prompt:
          "What does it mean when the video describes PSAN as a standalone document?",
        options: [
          "It can only be issued after a Certificate of Compliance has been completed",
          "It must always be attached to another PIRB document",
          "It can be issued independently of a Certificate of Compliance, including at the start of a job",
          "It can only be issued once all plumbing repairs have been completed",
        ],
        correct: 2,
      },
      {
        prompt:
          "Which combination of information may be included in a PSAN to help a client understand an identified plumbing condition?",
        options: [
          "Only a description of the repairs the plumber wishes to undertake",
          "The observed condition, supporting photographs, level of concern or risk, and recommended action",
          "A list of every plumbing installation on the property, whether assessed or not",
          "The plumber's contact details and a quotation for additional work",
        ],
        correct: 1,
      },
      {
        prompt:
          "Which statement correctly explains the difference between a PSAN and a Certificate of Compliance (CoC)?",
        options: [
          "A CoC must always be issued before a plumber can prepare a PSAN",
          "Both documents serve exactly the same purpose and can always be used interchangeably",
          "A PSAN certifies completed work, while a CoC is used to disclose unrelated plumbing conditions",
          "A PSAN records and explains observed conditions, while a CoC deals with completed and certified work where applicable",
        ],
        correct: 3,
      },
    ];
  if (!induction)
    lessons[5].questions = [
      {
        prompt:
          "According to the video, what two matters must a plumber keep separate when identifying an additional plumbing condition during insurance work?",
        options: [
          "The age of the installation and the cost of replacement",
          "What the insurer is obligated to pay for and what the client should be informed about",
          "The plumber's quotation and the client's insurance premium",
          "The insurer's preferred contractor and the client's preferred plumber",
        ],
        correct: 1,
      },
      {
        prompt:
          "What is the difference between disclosure and rectification, as explained in the video?",
        options: [
          "Disclosure involves repairing the problem, while rectification involves recording it",
          "Disclosure and rectification are two different terms for the same process",
          "Disclosure involves informing the client about an identified condition and its significance, while rectification involves carrying out work to correct it",
          "Disclosure means obtaining approval from the insurer, while rectification means issuing a PSAN",
        ],
        correct: 2,
      },
      {
        prompt:
          "How does PSAN assist a plumber when an additional plumbing condition is identified during insurance-related work?",
        options: [
          "It provides a professional way to record the condition, explain the findings and document that the client was informed",
          "It automatically extends the insurer's approved scope to include the additional condition",
          "It guarantees that the insurer will pay for the additional repairs",
          "It replaces the requirement to communicate directly with the policyholder",
        ],
        correct: 0,
      },
      {
        prompt:
          "When explaining an additional plumbing condition to a policyholder, which approach does the video recommend?",
        options: [
          "Avoid discussing the additional condition until the insurance company has issued a revised quotation",
          "Encourage the client to dispute the insurance claim before explaining the condition",
          "Clearly explain what was found, distinguish between approved and additional work, and avoid promising insurance cover that has not been authorised",
          "Tell the client that the insurer is legally required to pay for every problem discovered",
        ],
        correct: 2,
      },
    ];
  if (!induction)
    lessons[6].questions = [
      {
        prompt:
          "What is the primary difference between a PSAN and a quotation, as explained in the video?",
        options: [
          "A PSAN automatically authorises additional repairs, while a quotation is only used to record plumbing conditions",
          "A PSAN is a professional disclosure record, while a quotation deals with the proposed work and its commercial arrangements",
          "A PSAN must include the cost of all repairs before it can be issued",
          "A quotation replaces the need for professional disclosure once the client agrees to the work",
        ],
        correct: 1,
      },
      {
        prompt:
          "Which sequence correctly reflects the principle emphasised in the video regarding professional responsibility and business opportunities?",
        options: [
          "Business opportunity first, followed by professional obligation and client protection",
          "Client approval first, followed by additional work and professional disclosure",
          "Professional obligation first, trust and protection follow, and business opportunity comes second",
          "Trust and protection first, followed by business opportunity and professional obligation",
        ],
        correct: 2,
      },
      {
        prompt:
          "A plumber explains an identified condition, records it through the disclosure process and recommends further work. The client decides not to proceed immediately. What does this mean for the disclosure?",
        options: [
          "The professional disclosure has still been carried out because the client was informed, the condition was recorded and the client was given a choice",
          "The disclosure has failed because the client did not approve the repairs",
          "The plumber must continue persuading the client until they agree to the work",
          "The plumber should withdraw the disclosure because no further work was authorised",
        ],
        correct: 0,
      },
      {
        prompt:
          "How can properly handled professional disclosure create future business opportunities for a plumber?",
        options: [
          "By making the client feel obligated to approve the recommended repairs",
          "By emphasising the most serious possible consequences of a condition to encourage immediate action",
          "By including quotations for additional repairs in every PSAN",
          "By building trust through clear communication and professional behaviour, allowing additional work to follow naturally if the client chooses",
        ],
        correct: 3,
      },
    ];
  if (!induction) {
    lessons[7].demoResources = true;
    lessons[7].questions = [];
    lessons[8].videoOnly = true;
    lessons[8].noAssessment = true;
    lessons[8].questions = [];
    lessons[9].assessmentOnly = true;
    lessons[9].questions = [];
  }
  if (!induction)
    lessons[9].questions = [
      {
        prompt:
          "A plumber wants to issue a PSAN whenever they visit a client, regardless of whether anything relevant has been observed. Which consideration should guide them?",
        options: [
          "Whether the plumber has enough photographs of the property",
          "Whether there is a relevant condition requiring professional assessment and disclosure",
          "Whether the client has previously purchased a PSAN",
          "Whether issuing more documents will increase revenue",
        ],
        correct: 1,
      },
      {
        prompt:
          "A plumber identifies an important plumbing condition outside the agreed scope of work. The plumber did not cause it, and the client has not requested repairs. What should the plumber do?",
        options: [
          "Only mention the condition if the client notices it independently",
          "Immediately repair the condition without the client's approval",
          "Appropriately inform the client about the condition and explain its significance",
          "Ignore the condition because it falls outside the agreed work",
        ],
        correct: 2,
      },
      {
        prompt:
          "A plumber believes that disclosing a plumbing condition automatically makes them responsible for repairing it. Which statement is correct?",
        options: [
          "Informing a client about a condition does not automatically make the plumber responsible for fixing it",
          "Disclosure automatically extends the original scope of work",
          "A plumber must repair every condition they identify",
          "A plumber should only disclose conditions they are willing to repair",
        ],
        correct: 0,
      },
      {
        prompt:
          "A plumber identifies a relevant condition during a repair but has not been contracted to conduct a full property inspection. What is the appropriate approach?",
        options: [
          "Automatically expand the scope of work to include a full inspection",
          "Ignore all conditions outside the original repair",
          "Responsibly communicate relevant observations without assuming an obligation to search for every possible fault",
          "Inspect every plumbing component before completing the repair",
        ],
        correct: 2,
      },
      {
        prompt:
          "Why does using a PSAN normally carry a fee when it is issued separately from a CoC?",
        options: [
          "Because every PSAN includes a mandatory inspection of the entire property",
          "Because it gives the issuing plumber the exclusive right to carry out the repairs",
          "Because the fee includes the cost of any additional repairs the plumber recommends",
          "Because the fee supports a verifiable PIRB document with unique numbering and the systems and processes behind it",
        ],
        correct: 3,
      },
      {
        prompt:
          "What is the main difference between the old Non-Conformance Notice (NCN) approach and the PSAN approach?",
        options: [
          "PSAN is primarily intended to provide quotations for additional work",
          "PSAN requires plumbers to repair all identified conditions immediately",
          "PSAN removes the need to identify important plumbing conditions",
          "PSAN shifts the emphasis from simply identifying non-compliance towards professionally assessing, explaining and recording relevant plumbing conditions",
        ],
        correct: 3,
      },
      {
        prompt:
          "A client asks whether receiving a PSAN means they have agreed to purchase additional plumbing services. What is the correct response?",
        options: [
          "No, because repairs are not permitted after a PSAN has been issued",
          "No, PSAN records and explains observations; any commercial arrangement is handled separately",
          "Yes, the client must appoint the issuing plumber for repairs",
          "Yes, every PSAN is automatically an accepted quotation",
        ],
        correct: 1,
      },
      {
        prompt:
          "A PSAN includes photographs of an identified plumbing condition but does not explain why the condition matters. What is missing?",
        options: [
          "The written context needed to help the client understand the significance of the observation",
          "An insurance claim number",
          "An automatic instruction to proceed with repairs",
          "Proof that the plumber caused the condition",
        ],
        correct: 0,
      },
      {
        prompt:
          "Which statement correctly explains the relationship between a PSAN and a Certificate of Compliance (CoC)?",
        options: [
          "A CoC must always be issued before a PSAN",
          "A PSAN records and explains observed conditions, while a CoC deals with completed and certified work where applicable",
          "Both documents serve exactly the same purpose",
          "A PSAN replaces the need for a CoC in every situation",
        ],
        correct: 1,
      },
      {
        prompt:
          "According to the course, what happens to the PSAN charge when it is issued in conjunction with a PIRB Certificate of Compliance?",
        options: [
          "The CoC becomes invalid",
          "The PSAN is charged separately at the standard rate",
          "The PSAN fee is doubled",
          "There is no charge for the PSAN",
        ],
        correct: 3,
      },
      {
        prompt:
          "An insurer authorises the replacement of a damaged geyser. During the repair, the plumber discovers an important existing condition outside the approved insurance scope. What is the correct approach?",
        options: [
          "Inform the client about the condition while clearly distinguishing it from the approved insurance work",
          "Promise the client that the insurer will pay for the additional repairs",
          "Ignore the condition because the insurer has not approved payment",
          "Include the additional repairs in the insurance invoice without authorisation",
        ],
        correct: 0,
      },
      {
        prompt:
          "A plumber identifies a serious condition that may prevent an installation from being safely recommissioned. What should the plumber understand?",
        options: [
          "The condition can always be left for the client to address later",
          "The insurer must pay for the condition regardless of the policy",
          "Disclosure automatically allows the installation to be recommissioned",
          "Some serious conditions may need to be addressed before recommissioning or certification can take place",
        ],
        correct: 3,
      },
      {
        prompt:
          "An insurance company instructs a plumber not to disclose an important condition because it falls outside the approved claim. Which principle applies?",
        options: [
          "Neither the insurer nor anyone else can prevent a plumber from making a legally or professionally required disclosure",
          "The plumber must remove the condition from their records",
          "The condition may only be disclosed if the insurer agrees to pay",
          "The insurer determines what the plumber may disclose",
        ],
        correct: 0,
      },
      {
        prompt:
          "A plumber explains an important condition and recommends further work. The client says they would prefer to deal with it later. Provided the installation can safely remain in use and no immediate action is required, what should the plumber do?",
        options: [
          "Automatically begin the repairs to prevent further problems",
          "Continue pressuring the client until they agree to proceed",
          "Respect the client's decision, while ensuring the relevant information has been appropriately communicated and recorded",
          "Withdraw the disclosure because the client has not approved repairs",
        ],
        correct: 2,
      },
      {
        prompt:
          "Which approach best demonstrates the professional client communication principles taught in the course?",
        options: [
          "Explain what was observed, why it matters and what should happen next, then allow the client to make an informed decision",
          "Tell the client that all identified conditions must be repaired by the plumber who issued the PSAN",
          "Use complicated technical language to emphasise the seriousness of the situation",
          "Present a quotation first and explain the condition only after the client accepts it",
        ],
        correct: 0,
      },
    ];
  const learningConfig = window.PIRBLearningConfig || {};
  const legacyKey = "pirb-psan-course-v1";
  /* PSAN progress is stored per plumber so users sharing a browser don't see each other's progress */
  const key = induction
    ? "pirb-induction-demo-v1"
    : learningConfig.userId
      ? legacyKey + "-u" + learningConfig.userId
      : legacyKey;
  let progress;
  try {
    /* One-time move of progress saved under the old shared key */
    if (!induction && key !== legacyKey && localStorage.getItem(key) === null) {
      const legacy = localStorage.getItem(legacyKey);
      if (legacy !== null) localStorage.setItem(key, legacy);
      localStorage.removeItem(legacyKey);
    }
    progress = JSON.parse(localStorage.getItem(key)) || {};
  } catch {
    progress = {};
  }
  /* The server (users_plumber.allow_psan) is the source of truth. If PSAN is not
     allowed but this browser still holds a completed / passed course, clear it so
     the plumber can retake the course (which unlocks PSAN and logs the diary entry). */
  if (
    !induction &&
    learningConfig.allowPsan !== undefined &&
    Number(learningConfig.allowPsan) !== 1 &&
    (progress.completion || progress["block-10"]?.passed)
  ) {
    progress = {};
    try {
      localStorage.setItem(key, JSON.stringify(progress));
    } catch {}
  }
  if (!induction && !progress["block-1"]?.videoId) delete progress["block-1"];
  if (!induction && progress["block-9"] && !progress["block-9"].recapVersion) {
    delete progress["block-9"];
    delete progress["block-10"];
  }
  const hosts = new Set();
  const clips = new Map();
  let hostNumber = 0,
    finalTimer = null;
  function save() {
    try {
      localStorage.setItem(key, JSON.stringify(progress));
    } catch {}
    hosts.forEach((h) => {
      if (!h.isConnected) hosts.delete(h);
      else render(h);
    });
  }
  const esc = (s) =>
    String(s).replace(
      /[&<>"']/g,
      (c) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        })[c],
    );
  function isDone(l) {
    if (l.demoResources)
      return (
        progress[l.id]?.submodules?.every(Boolean) &&
        progress[l.id].submodules.length === 3
      );
    return induction || l.videoOnly
      ? progress[l.id]?.watched
      : progress[l.id]?.passed;
  }
  function completed() {
    return lessons.filter(isDone).length;
  }
  function getCompletion() {
    return !induction && progress.completion
      ? { ...progress.completion }
      : null;
  }
  function recordCompletion() {
    const final = progress[finalId];
    if (
      induction ||
      progress.completion ||
      progress.demoCompleted ||
      !final?.passed ||
      !final.submittedAt ||
      completed() !== lessons.length
    )
      return null;
    progress.completion = {
      courseId: "pirb-psan",
      completedAt: new Date(final.submittedAt).toISOString(),
    };
    delete progress.lastModuleId;
    return getCompletion();
  }
  function moduleMeta(l) {
    const content = l.demoResources ? "3 submodules" : "1 module",
      assessment =
        l.demoResources || l.noAssessment ? "No assessment" : "Assessment";
    return (
      '<span class="lh-module-meta"><span><span aria-hidden="true">◷</span> ' +
      (l.assessmentOnly ? "30 minutes" : "± 5 minutes") +
      '</span><span><span aria-hidden="true">▦</span> ' +
      content +
      '</span><span><span aria-hidden="true">▤</span> ' +
      assessment +
      "</span></span>"
    );
  }
  function render(host) {
    stopPlayer(host);
    if (!host.dataset.learningId)
      host.dataset.learningId =
        (induction ? "lh-induction-" : "lh-") + ++hostNumber;
    delete host.dataset.activeLesson;
    // Allow PSAN is only set by passing this course, so show it as completed
    const total = lessons.length,
      count = courseDisabled ? total : completed(),
      finished = courseDisabled || Boolean(getCompletion()),
      expanded = !finished && host.dataset.modulesOpen === "true";   
    host.innerHTML =
      '<div class="lh-course"><div class="lh-course-card"><img class="lh-course-image' +
      (!induction && media?.imageFit === "banner" ? " lh-course-banner" : "") +
      '" src="' +
      esc(courseImage) +
      '" alt="' +
      esc(courseImageAlt) +
      '"><div class="lh-cover">' +
      (induction ? "<span>MICROLEARNING · DEMO COURSE</span>" : "") +
      "<h2>" +
      (induction
        ? "PIRB Induction Program"
        : "Understanding and Applying the PSAN") +
      '</h2><details class="lh-description"><summary>Course Description</summary><p>' +
      (induction
        ? "Learn how to understand your compliance review, interpret notices, plan your response and share useful evidence. Four video modules introduce the review process. Watch all four, then complete one 10-question assessment to finish the program."
        : "The PIRB Plumbing Systems Assessment Notice (PSAN) gives plumbers a formal way to record and communicate existing plumbing problems or non-compliances identified on site. This course explains what a PSAN is, when and why it should be issued, and how it differs from a Certificate of Compliance (CoC). You’ll learn how to apply it confidently in everyday plumbing situations.") +
      "</p></details><b>" +
      ((induction ? progress.finalPassed : finished)
        ? "Course completed ✓"
        : count + " of " + total + " blocks completed") +
      '</b><div class="lh-course-meta"><span>◷ ' +
      (induction ? "Demo videos" : "± 60 minutes") +
      "</span><span>▤ " +
      (induction ? "Final assessment" : "Video + assessment") +
      "</span><span>▦ " +
      total +
      " modules</span>" +
      (induction ? "" : "<span>CPD Credit Value: 2 points</span>") +
      '</div></div><div class="lh-progress"><progress max="' +
      total +
      '" value="' +
      count +
      '" aria-label="Course progress"></progress><span>' +
      Math.round((count / total) * 100) +
      '%</span></div><button type="button" class="lh-learn-toggle" aria-expanded="' +
      expanded +
      '" aria-controls="' +
      host.dataset.learningId +
      '-modules">' +
      (expanded ? "Hide modules" : "Let’s Learn") +
      '</button></div><div class="lh-modules" id="' +
      host.dataset.learningId +
      '-modules" ' +
      (expanded ? "" : "hidden") +
      '><div class="lh-blocks">' +
      lessons
        .map((l, i) => {
          const done = isDone(l),
            unlocked = i === 0 || isDone(lessons[i - 1]);
          return (
            '<button type="button" class="' +
            (unlocked &&
            !done &&
            lessons.findIndex((item) => !isDone(item)) === i
              ? "lh-next-module"
              : "") +
            '" data-lesson="' +
            i +
            '" aria-expanded="false" aria-controls="' +
            host.dataset.learningId +
            '-player" ' +
            (!unlocked ? "disabled" : "") +
            '><span class="lh-step' +
            (done ? " lh-step-completed" : "") +
            '">' +
            (done ? "✓" : i + 1) +
            "</span><span><strong>" +
            esc(l.title) +
            "</strong>" +
            (done || unlocked
              ? ""
              : "<small>Locked · complete the previous block</small>") +
            moduleMeta(l) +
            '</span><span aria-hidden="true">' +
            (unlocked ? "›" : "○") +
            "</span></button>"
          );
        })
        .join("") +
      '</div><div class="lh-player" id="' +
      host.dataset.learningId +
      '-player"></div></div></div>';
    if (finished) {
      host.querySelector(".lh-modules").remove();
      const label = document.createElement("span");
      label.className = "lh-learn-toggle lh-course-completed";
      label.textContent = "Completed";
      host.querySelector(".lh-learn-toggle").replaceWith(label);
      if (courseDisabled)
        host.querySelector(".lh-course").classList.add("lh-course-disabled");
      return;
    }
    renderDemo(host);
    host.querySelector(".lh-learn-toggle").onclick = () => {
      const modules = host.querySelector(".lh-modules"),
        button = host.querySelector(".lh-learn-toggle");
      modules.hidden = !modules.hidden;
      host.dataset.modulesOpen = String(!modules.hidden);
      button.setAttribute("aria-expanded", String(!modules.hidden));
      button.textContent = modules.hidden ? "Let’s Learn" : "Hide modules";
      if (modules.hidden) {
        modules.querySelector("video")?.pause();
        host.youtubePlayer?.pauseVideo();
      }
    };
    host
      .querySelectorAll("[data-lesson]")
      .forEach(
        (b) => (b.onclick = () => openLesson(host, Number(b.dataset.lesson))),
      );
  }
  async function demoClip(l) {
    if (clips.has(l.id)) return clips.get(l.id);
    const canvas = document.createElement("canvas");
    canvas.width = 720;
    canvas.height = 405;
    const ctx = canvas.getContext("2d"),
      stream = canvas.captureStream(10),
      rec = new MediaRecorder(stream, { mimeType: "video/webm" }),
      chunks = [];
    const result = new Promise((resolve) => {
      rec.ondataavailable = (e) => chunks.push(e.data);
      rec.onstop = () => {
        stream.getTracks().forEach((t) => t.stop());
        resolve(URL.createObjectURL(new Blob(chunks, { type: "video/webm" })));
      };
    });
    rec.start();
    const pulse = setInterval(() => {
      ctx.fillStyle = "#806b4e";
      ctx.fillRect(0, 400, ((Date.now() % 1000) / 1000) * 720, 5);
    }, 100);
    for (let i = 0; i < 4; i++) {
      ctx.fillStyle = "#f5f0e7";
      ctx.fillRect(0, 0, 720, 405);
      ctx.fillStyle = "#16324f";
      ctx.font = "24px Arial";
      const words = l.points[i].split(" ");
      let line = "",
        y = 170;
      for (const word of words) {
        if (ctx.measureText(line + word).width > 660) {
          ctx.fillText(line, 28, y);
          line = "";
          y += 36;
        }
        line += word + " ";
      }
      ctx.fillText(line, 28, y);
      ctx.font = "16px Arial";
      ctx.fillText("Demo learning clip · " + (i + 1) + " / 4", 28, 365);
      await new Promise((r) => setTimeout(r, 2000));
    }
    clearInterval(pulse);
    rec.stop();
    const url = await result;
    clips.set(l.id, url);
    return url;
  }
  function renderDemo(host) {
    if (induction || !window.PIRBLearningConfig?.showDemoTools) return;
    host.insertAdjacentHTML(
      "beforeend",
      '<aside class="lh-demo-tools"><strong>Demo shortcut</strong><p>Complete all modules and fill in the correct quiz answers for this demo.</p><button type="button" class="button" data-demo-complete>Complete all modules</button> <button type="button" class="button" data-demo-clear>Clear all modules</button> <button type="button" class="button" data-demo-start>Start at PSAN Demo</button> <button type="button" class="button" data-demo-final>Start at Final Assessment</button> <button type="button" class="button" data-demo-stop>Stop assessment</button>' +
        (progress.demoCompleted
          ? '<p role="status">Demo completed — all modules unlocked, with correct answers filled in.</p><details><summary>View correct answers</summary>' +
            lessons
              .filter((l) => l.questions.length)
              .map(
                (l) =>
                  "<h3>" +
                  esc(l.title) +
                  "</h3><ol>" +
                  l.questions
                    .map(
                      (q) =>
                        "<li>" +
                        esc(q.prompt) +
                        "<br><strong>" +
                        esc(q.options[q.correct]) +
                        "</strong></li>",
                    )
                    .join("") +
                  "</ol>",
              )
              .join("") +
            "<p>PSAN Demo and Course recap have no quiz. Final assessment questions are still to be added.</p></details>"
          : "") +
        "</aside>",
    );
    host.querySelector("[data-demo-start]").onclick = () => {
      stopFinalForDemo();
      host.dataset.demoSection = "-1";
      progress = {};
      lessons.slice(0, 7).forEach((l) => {
        progress[l.id] = {
          watched: true,
          passed: true,
          answers: l.questions.map((q) => q.correct),
          ...(l.noAssessment ? { recapVersion: 1 } : {}),
          ...(l.demoResources ? { submodules: [true, true, true] } : {}),
          ...(l.youtubeId || l.videoUrl
            ? { videoId: l.youtubeId || l.videoUrl }
            : {}),
        };
      });
      host.dataset.modulesOpen = "true";
      save();
      openLesson(host, 7);
    };
    host.querySelector("[data-demo-final]").onclick = () => {
      stopFinalForDemo();
      progress = {};
      lessons.slice(0, -1).forEach((l) => {
        progress[l.id] = {
          watched: true,
          passed: true,
          score: l.questions.length,
          answers: l.questions.map((q) => q.correct),
          ...(l.noAssessment ? { recapVersion: 1 } : {}),
          ...(l.demoResources ? { submodules: [true, true, true] } : {}),
          ...(l.youtubeId || l.videoUrl
            ? { videoId: l.youtubeId || l.videoUrl }
            : {}),
        };
      });
      host.dataset.modulesOpen = "true";
      save();
      openLesson(host, lessons.length - 1);
    };
    host.querySelector("[data-demo-stop]").onclick = () => {
      stopFinalForDemo();
      host.dataset.modulesOpen = "true";
      save();
      if (isDone(lessons[8])) openLesson(host, lessons.length - 1);
    };
    host.querySelector("[data-demo-clear]").onclick = () => {
      stopFinalForDemo();
      delete host.dataset.demoSection;
      progress = {};
      save();
    };
    host.querySelector("[data-demo-complete]").onclick = () => {
      stopFinalForDemo();
      lessons.forEach((l) => {
        progress[l.id] = {
          ...progress[l.id],
          watched: true,
          passed: true,
          answers: l.questions.map((q) => q.correct),
          ...(l.noAssessment ? { recapVersion: 1 } : {}),
          ...(l.demoResources ? { submodules: [true, true, true] } : {}),
          ...(l.youtubeId || l.videoUrl
            ? { videoId: l.youtubeId || l.videoUrl }
            : {}),
        };
      });
      progress.demoCompleted = true;
      host.dataset.modulesOpen = "true";
      save();
    };
  }
  const demoSections = [
    {
      title: "Create a PSAN — visual guide",
      description:
        "Download the visual, step-by-step guide to completing a PSAN, from assessment details and observations to reviewing and issuing the notice.",
      href: baseurl() + "assets/learning_hub/guides/PSAN-visual-guide.pdf",
      action: "Download PSAN guide",
      download: true,
    },
    {
      title: "Link it to a COC — visual guide",
      description:
        "Download the visual guide to linking an existing PSAN to a COC or creating a new PSAN while completing the COC.",
      href: baseurl() + "assets/learning_hub/guides/COC-PSAN-linking-guide.pdf",
      action: "Download linking guide",
      download: true,
    },
    {
      title: "Try the PSAN Demo",
      description:
        "Use the visual guides to practise completing a PSAN in the demo.",
      href:
        window.PIRBLearningConfig?.psanDemoUrl ||
        "https://www.staging.audit-it.co.za/plumber/psandemo/index",
      action: "Open PSAN Demo ↗",
    },
  ];
  function renderDemoSections(host) {
    const area = host.querySelector(".lh-player"),
      done = progress["block-8"]?.submodules || [false, false, false],
      active = Number(host.dataset.demoSection ?? -1);
    area.innerHTML =
      '<div class="lh-submodules"><p>' +
      done.filter(Boolean).length +
      " of 3 submodules completed</p>" +
      demoSections
        .map((section, i) => {
          const unlocked = i === 0 || done[i - 1],
            expanded = unlocked && active === i,
            id = host.dataset.learningId + "-sub-" + i;
          return (
            '<section><button type="button" class="lh-submodule-toggle ' +
            (unlocked && !done[i] && done.findIndex((value) => !value) === i
              ? "lh-next-submodule"
              : "") +
            '" data-submodule="' +
            i +
            '" aria-expanded="' +
            expanded +
            '" aria-controls="' +
            id +
            '" ' +
            (unlocked ? "" : "disabled") +
            '><span class="lh-step ' +
            (done[i] ? "lh-step-completed" : "") +
            '">' +
            (done[i] ? "✓" : i + 1) +
            "</span><span><strong>" +
            esc(section.title) +
            "</strong>" +
            (!unlocked
              ? "<small>Locked · complete the previous submodule</small>"
              : "") +
            moduleMeta({
              demoResources: false,
              questions: [],
              noAssessment: true,
            }) +
            '</span><span aria-hidden="true">' +
            (unlocked ? (expanded ? "⌄" : "›") : "○") +
            '</span></button><div class="lh-submodule-content" id="' +
            id +
            '" ' +
            (expanded ? "" : "hidden") +
            "><p>" +
            esc(section.description) +
            '</p><a class="button" data-sub-action="' +
            i +
            '" href="' +
            esc(section.href) +
            '" ' +
            (section.download ? "download" : 'target="_blank" rel="noopener"') +
            ">" +
            esc(section.action) +
            "</a></div></section>"
          );
        })
        .join("") +
      (done.every(Boolean)
        ? '<div class="lh-success" role="status"><p>PSAN Demo completed. Course recap is now unlocked.</p><button class="button" data-final>Continue to Course recap</button></div>'
        : "") +
      "</div>";
    area.querySelectorAll("[data-submodule]").forEach(
      (button) =>
        (button.onclick = () => {
          host.dataset.demoSection = String(
            active === Number(button.dataset.submodule)
              ? -1
              : button.dataset.submodule,
          );
          renderDemoSections(host);
        }),
    );
    area.querySelectorAll("[data-sub-action]").forEach(
      (link) =>
        (link.onclick = () => {
          const index = Number(link.dataset.subAction);
          if (index > 0 && !done[index - 1]) return;
          setTimeout(() => {
            const next = [
              ...(progress["block-8"]?.submodules || [false, false, false]),
            ];
            next[index] = true;
            progress["block-8"] = {
              ...progress["block-8"],
              submodules: next,
              passed: next.every(Boolean),
            };
            host.dataset.demoSection = String(index < 2 ? index + 1 : index);
            save();
            openLesson(host, 7);
          }, 0);
        }),
    );
    area
      .querySelector("[data-final]")
      ?.addEventListener("click", () => openLesson(host, 8));
  }
  function stopPlayer(host) {
    host.youtubePlayer?.destroy();
    host.youtubePlayer = null;
    host.vimeoPlayer?.destroy().catch(() => {});
    host.vimeoPlayer = null;
    host.querySelector("video")?.pause();
  }
  async function vimeoAPI() {
    if (window.Vimeo?.Player) return;
    if (!window.pirbVimeoReady)
      window.pirbVimeoReady = new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = "https://player.vimeo.com/api/player.js";
        script.onload = () => resolve();
        script.onerror = () => {
          window.pirbVimeoReady = null;
          reject(new Error("Vimeo could not load"));
        };
        document.head.append(script);
      });
    return window.pirbVimeoReady;
  }
  async function youtubeAPI() {
    if (window.YT?.Player) return;
    if (!window.pirbYouTubeReady)
      window.pirbYouTubeReady = new Promise((resolve, reject) => {
        const previous = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = () => {
          previous?.();
          resolve();
        };
        const script = document.createElement("script");
        script.src = "https://www.youtube.com/iframe_api";
        script.onerror = () => reject(new Error("YouTube could not load"));
        document.head.append(script);
      });
    return window.pirbYouTubeReady;
  }
  async function openLesson(host, index) {
    if (courseDisabled || getCompletion()) return;
    if((finalActive()||progress['block-10']?.attempts>0&&!progress['block-10']?.passed)&&index!==lessons.length-1)return;
    const l = lessons[index],
      area = host.querySelector(".lh-player"),
      trigger = host.querySelector('[data-lesson="' + index + '"]');
    if (index > 0 && !isDone(lessons[index - 1])) return;
    stopPlayer(host);
    if (!finalActive() && host.dataset.activeLesson === String(index)) {
      area.replaceChildren();
      trigger.setAttribute("aria-expanded", "false");
      delete host.dataset.activeLesson;
      return;
    }
    host
      .querySelectorAll("[data-lesson]")
      .forEach((b) => b.setAttribute("aria-expanded", "false"));
    if (!induction && progress.lastModuleId !== l.id) {
      progress.lastModuleId = l.id;
      persist();
    }
    host.dataset.activeLesson = String(index);
    trigger.setAttribute("aria-expanded", "true");
    trigger.after(area);
    if (l.demoResources) {
      renderDemoSections(host);
      area.scrollIntoView({ block: "nearest", behavior: "smooth" });
      return;
    }
    if (l.assessmentOnly) {
      area.innerHTML = '<div class="lh-assessment"></div>';
      finalIntroduction(host, l, index);
      area.scrollIntoView({ block: "nearest", behavior: "smooth" });
      return;
    }
    area.innerHTML =
      "<p data-loading>Loading video…</p>" +
      (l.youtubeId
        ? '<div class="lh-youtube"><div data-youtube></div></div>'
        : l.vimeoId
        ? '<div class="lh-youtube"><iframe data-vimeo src="https://player.vimeo.com/video/' +
          encodeURIComponent(l.vimeoId) +
          '?autopause=0&amp;dnt=1" allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen title="' +
          esc(l.title) +
          ' video"></iframe></div>'
        : '<video controls playsinline preload="metadata" aria-label="' +
          esc(l.title) +
          ' video"></video>') +
      '<p data-video-hint>Watch the full video to unlock the assessment.</p><button type="button" class="button" data-assess hidden>Take the assessment</button><div class="lh-assessment"></div>';
    area.scrollIntoView({ block: "nearest", behavior: "smooth" });
    const button = area.querySelector("[data-assess]"),
      target = area.querySelector("[data-youtube], [data-vimeo]"),
      video = area.querySelector("video");
    const current = () =>
      area.isConnected &&
      (target
        ? area.contains(target) ||
          host.youtubePlayer?.getIframe()?.parentElement ===
            area.querySelector(".lh-youtube")
        : area.contains(video));
    const finish = () => {
      if (!current()) return;
      progress[l.id] = {
        ...progress[l.id],
        watched: true,
        ...(l.noAssessment ? { recapVersion: 1 } : {}),
        ...(l.youtubeId || l.videoUrl
          ? { videoId: l.youtubeId || l.videoUrl }
          : {}),
      };
      try {
        localStorage.setItem(key, JSON.stringify(progress));
      } catch {}
      if (l.videoOnly || (induction && index < 3)) {
        save();
        openLesson(host, index + 1);
        return;
      }
      if (progress[l.id]?.passed) {
        area.querySelector("[data-video-hint]").textContent = "";
        return;
      }
      button.hidden = false;
      area.querySelector("[data-video-hint]").textContent =
        "Video complete. You can now take the assessment.";
    };
    button.hidden =
      Boolean(progress[l.id]?.passed) ||
      l.videoOnly ||
      !progress[l.id]?.watched ||
      (induction && index < 3);
    if (progress[l.id]?.watched)
      area.querySelector("[data-video-hint]").textContent =
        "Video complete. You can take the assessment again.";
    if (l.videoOnly)
      area.querySelector("[data-video-hint]").textContent = progress[l.id]
        ?.watched
        ? "Module completed. The final assessment is unlocked."
        : "Watch the full video to complete this module and unlock the final assessment.";
    button.onclick = () =>
      assessment(
        host,
        induction
          ? {
              ...l,
              questions: lessons.flatMap((item) => item.questions).slice(0, 10),
            }
          : l,
        index,
      );
    if (progress[l.id]?.passed && !induction) {
      button.remove();
      area.querySelector("[data-video-hint]").textContent = "";
      assessment(host, l, index);
    }
    try {
      if (l.youtubeId) {
        await youtubeAPI();
        if (!area.contains(target)) return;
        host.youtubePlayer = new YT.Player(target, {
          videoId: l.youtubeId,
          width: "100%",
          height: "100%",
          playerVars: { playsinline: 1, origin: location.origin },
          events: {
            onReady: (event) => {
              event.target.getIframe().title = l.title + " video";
              area.querySelector("[data-loading]")?.remove();
            },
            onStateChange: (event) => {
              if (event.data === YT.PlayerState.ENDED) finish();
            },
            onError: () => {
              if (area.querySelector("[data-video-hint]"))
                area.querySelector("[data-video-hint]").textContent =
                  "YouTube could not play this video here. Please check your connection and try again.";
            },
          },
        });
      } else if (l.vimeoId) {
        await vimeoAPI();
        if (!area.contains(target)) return;
        const player = new Vimeo.Player(target);
        host.vimeoPlayer = player;
        let watched = 0,
          duration = 0;
        player.getDuration().then((d) => (duration = d)).catch(() => {});
        player.on("loaded", () => area.querySelector("[data-loading]")?.remove());
        player.ready().then(() => area.querySelector("[data-loading]")?.remove()).catch(() => {});
        player.on("timeupdate", ({ seconds, duration: d }) => {
          if (d) duration = d;
          if (seconds <= watched + 1.5) watched = Math.max(watched, seconds);
        });
        /* Same rule as the MP4 player: no skipping ahead until watched once */
        player.on("seeked", ({ seconds }) => {
          if (!progress[l.id]?.watched && seconds > watched + 1.5)
            player.setCurrentTime(watched).catch(() => {});
        });
        player.on("ended", () => {
          if (progress[l.id]?.watched || watched >= (duration ? duration - 1 : 7))
            finish();
        });
        player.on("error", () => {
          if (area.querySelector("[data-video-hint]"))
            area.querySelector("[data-video-hint]").textContent =
              "Vimeo could not play this video here. Please check your connection and try again.";
        });
      } else {
        let watched = 0;
        video.ontimeupdate = () => {
          if (video.currentTime <= watched + 1.5)
            watched = Math.max(watched, video.currentTime);
        };
        video.onseeking = () => {
          if (!progress[l.id]?.watched && video.currentTime > watched + 1.5)
            video.currentTime = watched;
        };
        video.onended = () => {
          if (
            watched >=
            (Number.isFinite(video.duration) ? video.duration - 1 : 7)
          )
            finish();
        };
        const url = l.videoUrl || (await demoClip(l));
        if (!area.contains(video)) return;
        video.src = url;
        area.querySelector("[data-loading]")?.remove();
      }
    } catch {
      if (current())
        area.querySelector("[data-loading]").textContent =
          "The video could not load. Please check your connection and try again.";
    }
  }
  const finalId='block-10',finalDuration=30*60*1000,finalMaxAttempts=3;
  // Migrate an active legacy retry without restarting its timer on reload.
  const savedFinal=progress[finalId];
  if(!induction&&savedFinal?.deadline&&!savedFinal.passed&&Number.isFinite(savedFinal.startedAt)){
    const correctedDeadline=savedFinal.startedAt+finalDuration;
    if(savedFinal.deadline!==correctedDeadline){
    savedFinal.deadline=correctedDeadline;
    persist();
    }
  }
  function stopFinalForDemo() {
    clearInterval(finalTimer);
    finalTimer = null;
    delete progress["block-10"];
    hosts.forEach((host) => lockCourseForFinal(host, false));
    persist();
  }
  function finalActive() {
    return (
      !induction &&
      Boolean(progress[finalId]?.deadline) &&
      !progress[finalId]?.passed
    );
  }
  function persist() {
    try {
      localStorage.setItem(key, JSON.stringify(progress));
    } catch {}
  }
  function lockCourseForFinal(host, locked) {
    host.classList.toggle("lh-final-running", locked);
    host.querySelectorAll("[data-lesson]").forEach((button) => {
      if (Number(button.dataset.lesson) !== lessons.length - 1)
        button.hidden = locked;
      else button.disabled = locked;
    });
    const toggle = host.querySelector(".lh-learn-toggle");
    if (toggle) toggle.disabled = locked;
    host
      .querySelectorAll(".lh-demo-tools button")
      .forEach((button) => (button.disabled = false));
  }
  function finalIntroduction(host, l, index) {
    const root = host.querySelector(".lh-assessment"),
      state = progress[finalId] || {};
    if(state.attempts>0&&!state.passed)lockCourseForFinal(host,true);
    if (state.passed) {
      assessment(host, l, index);
      return;
    }
    if (finalActive()) {
      assessment(host, l, index);
      return;
    }
  const remaining=finalMaxAttempts-(state.attempts||0);
  const previous=state.score!==undefined?'<div class="lh-final-notice" role="status"><p>You achieved '+Math.round(state.score/l.questions.length*100)+'% on this assessment. You need 80% to pass.</p><p>Attempt '+state.attempts+' of '+finalMaxAttempts+' completed. You have '+remaining+' attempt'+(remaining===1?'':'s')+' remaining. Your next attempt allows 30 minutes. Your previous answers will remain selected so you can review and change them.</p><p>If all three attempts are unsuccessful, the entire course resets and you must complete it again.</p></div>':'';
  root.innerHTML='<section class="lh-final-intro"><h3>Final Assessment</h3>'+previous+'<p>This assessment checks your understanding of the PSAN course.</p><ul><li>15 questions across 3 pages of 5.</li><li>You have 30 minutes for each attempt. The timer starts when you select Start assessment.</li><li>Pass mark: 80% — at least 12 of 15 correct.</li><li>You have 3 attempts. If all three are unsuccessful, the entire course resets and must be completed again.</li></ul><p>You may skip questions, go back and change your selections. Click a selected answer again to deselect it. Submit becomes available after you answer at least one question. Select Submit to see how many questions you have answered, then Confirm to submit. Unanswered questions count as incorrect.</p><p>The course modules are unavailable during an attempt. The timer continues if you leave or reload the page. When time expires, your selected answers are submitted automatically; unanswered questions count as incorrect.</p><button type="button" class="button" data-start-final>'+(state.attempts?'Start attempt '+(state.attempts+1)+' of '+finalMaxAttempts:'Start assessment')+'</button></section>';  
    root.querySelector("[data-start-final]").onclick = () => {
      if (finalActive()) {
        assessment(host, l, index);
        return;
      }
      const current=progress[finalId]||{};if(current.passed||(current.attempts||0)>=finalMaxAttempts)return;
      progress[finalId]={attempts:(current.attempts||0)+1,deadline:Date.now()+finalDuration,draftAnswers:(current.attempts?l.questions.map((q,i)=>(current.answers??current.draftAnswers)?.[i]??null):Array(l.questions.length).fill(null)),startedAt:Date.now()};
      delete progress.demoCompleted;
      persist();
      assessment(host, l, index);
    };
  }
  function startFinalClock(host) {
    clearInterval(finalTimer);
    const root = host.querySelector(".lh-assessment");
    root.insertAdjacentHTML(
      "afterbegin",
      '<div class="lh-final-clock"><strong>Time remaining</strong><span data-final-time role="timer" aria-label="Time remaining"></span></div>',
    );
    const tick = () => {
      if (!finalActive()) {
        clearInterval(finalTimer);
        return;
      }
      const remaining = Math.max(
          0,
          Math.ceil((progress[finalId].deadline - Date.now()) / 1000),
        ),
        clock = host.querySelector("[data-final-time]");
      if (clock) {
        clock.textContent =
          String(Math.floor(remaining / 60)).padStart(2, "0") +
          ":" +
          String(remaining % 60).padStart(2, "0");
        clock.parentElement.classList.toggle("lh-time-low", remaining <= 300);
      }
      if (remaining === 0) completeFinal(host, true);
    };
    finalTimer = setInterval(tick, 1000);
    tick();
  }
  function completeFinal(host, timedOut) {
    if (!finalActive()) return;
    const l = lessons[lessons.length - 1],
      state = progress[finalId],
      answers = state.draftAnswers || [],
      score = l.questions.reduce(
        (total, q, i) =>
          total +
          (answers[i] !== null &&
          answers[i] !== undefined &&
          answers[i] === q.correct
            ? 1
            : 0),
        0,
      ),
      percentage = Math.round((score / l.questions.length) * 100),
      passed = score >= 12;
    clearInterval(finalTimer);
    lockCourseForFinal(host, false);
    if(!passed&&state.attempts>=finalMaxAttempts){
      progress = { courseReset: { percentage, at: Date.now() } };
      host.dataset.modulesOpen = "true";
      save();
      return;
    }
    progress[finalId] = {
      ...state,
      deadline: null,
      score,
      answers: [...answers],
      passed,
      submittedAt: Date.now(),
      timedOut,
    };
    const completion = recordCompletion();
    save();
    if (completion) {
      window.dispatchEvent(
        new CustomEvent("pirb:course-completed", { detail: completion }),
      );
      return;
    }
    if (host.isConnected) {
      openLesson(host, lessons.length - 1);
      const root = host.querySelector(".lh-assessment");
      if (timedOut && root)
        root.insertAdjacentHTML(
          "afterbegin",
          '<p class="lh-final-notice" role="status">Time expired. Your selected answers were submitted automatically.</p>',
        );
    }
  }
  function shuffledIndices(length) {
    const indices = Array.from({ length }, (_, index) => index);
    for (let index = length - 1; index > 0; index--) {
      const other = Math.floor(Math.random() * (index + 1));
      [indices[index], indices[other]] = [indices[other], indices[index]];
    }
    return indices;
  }
  function assessment(host, l, index) {
    const root=host.querySelector('.lh-assessment'),state=progress[l.id]||{},attempts=state.attempts||0,passed=Boolean(state.passed),locked=attempts>=(l.assessmentOnly?finalMaxAttempts:2)&&!passed&&!(l.assessmentOnly&&finalActive());
    if (passed && !induction) {
      root.innerHTML =
        '<div class="lh-success" role="status"><h3>Assessment complete</h3><p>You achieved ' +
        Math.round(
          ((state.score ?? l.questions.length) / l.questions.length) * 100,
        ) +
        "% on this assessment.</p></div>";
      root.scrollIntoView({ block: "nearest", behavior: "smooth" });
      return;
    }
    // Keep display order separate from the original indices used by saved answers and scoring.
    const originalOrder = () =>
      l.questions.map((q, n) => ({
        question: n,
        options: q.options.map((_, j) => j),
      }));
    let order = state.quizOrder;
    if (induction) {
      order = originalOrder();
    } else if (!order) {
      order = shuffledIndices(l.questions.length).map((n) => ({
        question: n,
        options: shuffledIndices(l.questions[n].options.length),
      }));
      progress[l.id] = { ...state, quizOrder: order };
      persist();
    }
    const questionFields = order
      .map(({ question: n, options }, position) => {
        const q = l.questions[n];
        const choices = options
          .map(
            (j) =>
              '<label><input required type="radio" name="q' +
              n +
              '" value="' +
              j +
              '"> ' +
              esc(q.options[j]) +
              "</label>",
          )
          .join("");
        return (
          "<fieldset " +
          (locked || passed ? "disabled" : "") +
          "><legend>" +
          (position + 1) +
          ". " +
          esc(q.prompt) +
          "</legend>" +
          choices +
          "</fieldset>"
        );
      })
      .join("");
    root.innerHTML='<form><h3>'+(l.assessmentOnly||induction?'Final assessment':'Four-question assessment')+'</h3><p>Answer all '+l.questions.length+(l.assessmentOnly?' questions. You need at least 12 correct (80%) to pass. You may skip questions and return before submitting.':' correctly to complete this module. You have 2 attempts. If you fail both attempts, you must restart the module and watch the video again before retrying the assessment.')+'</p>'+questionFields+'<p class="lh-result" role="status">'+(state.score!==undefined?state.score+' of '+l.questions.length+' answers were correct':'')+'</p><p data-attempt role="status">Attempt '+attempts+' of '+(l.assessmentOnly?finalMaxAttempts:2)+'</p>'+(passed?'<p role="status">Assessment completed successfully.</p>':'<button class="button" type="submit" '+(locked?'hidden':'')+'>Check your answers</button>')+'<div data-restart '+(locked?'':'hidden')+'><p>You have used both attempts. Start the module again to retry.</p><button type="button" class="button" data-restart-module>Start module again</button></div></form>';
    root.querySelectorAll("fieldset").forEach((field, position) => {
      const n = order[position].question;
      const answer = progress.demoCompleted
        ? l.questions[n].correct
        : (state.draftAnswers ?? state.answers)?.[n];
      if (answer !== undefined && answer !== null) {
        const input = field.querySelector('input[value="' + answer + '"]');
        if (input) input.checked = true;
      }
    });
    const form = root.querySelector("form"),
      submit = form.querySelector('button[type="submit"]');
    const updateSubmit = () => {
      if (submit) {
        const answered = l.questions.filter((q, n) =>
          form.querySelector('input[name="q' + n + '"]:checked'),
        ).length;
        submit.disabled =
          passed ||
          locked ||
          (l.assessmentOnly ? answered === 0 : answered !== l.questions.length);
      }
    };
    const fields = Array.from(root.querySelectorAll("fieldset"));
    const selected = fields.map(
      (field) => field.querySelector("input:checked")?.value ?? null,
    );
    fields.forEach((field, n) =>
      field.querySelectorAll('input[type="radio"]').forEach((input) => {
        input.onclick = () => {
          if (locked || passed) return;
          if (selected[n] === input.value) input.checked = false;
          selected[n] = input.checked ? input.value : null;
          form.dispatchEvent(new Event("change", { bubbles: true }));
        };
      }),
    );
    let assessmentPage = 0,
      confirmSubmission = false;
    const paged = l.assessmentOnly && !induction,
      pageSize = 5,
      pages = Math.ceil(l.questions.length / pageSize);
    const answersNow = () =>
      l.questions.map((q, n) => {
        const input = form.querySelector('input[name="q' + n + '"]:checked');
        return input ? Number(input.value) : null;
      });
    if (paged) {
      fields.forEach((field) =>
        field
          .querySelectorAll("input")
          .forEach((input) => (input.required = false)),
      );
      form.insertAdjacentHTML(
        "afterbegin",
        '<nav class="lh-assessment-pages" aria-label="Assessment pages"><p data-page-status role="status"></p><div data-page-tabs></div></nav>',
      );
      form.insertAdjacentHTML(
        "beforeend",
        '<p data-submit-confirm class="lh-final-notice" role="status" hidden></p><div class="lh-assessment-navigation"><button type="button" class="button lh-page-arrow" data-page-back aria-label="Previous page" title="Previous page"><span aria-hidden="true">←</span></button><button type="button" class="button lh-page-arrow" data-page-next aria-label="Next page" title="Next page"><span aria-hidden="true">→</span></button></div>',
      );
      form.querySelector("[data-page-tabs]").innerHTML = Array.from(
        { length: pages },
        (_, i) =>
          '<button type="button" class="button" data-assessment-page="' +
          i +
          '">' +
          (i * pageSize + 1) +
          "–" +
          Math.min((i + 1) * pageSize, l.questions.length) +
          "</button>",
      ).join("");
      if (submit) {
        submit.textContent = "Submit";
        form.querySelector(".lh-assessment-navigation").append(submit);
      }
    }
    const updatePages = () => {
      if (!paged) return;
      fields.forEach(
        (field, n) =>
          (field.hidden = Math.floor(n / pageSize) !== assessmentPage),
      );
      form.querySelector("[data-page-status]").textContent =
        "Page " +
        (assessmentPage + 1) +
        " of " +
        pages +
        " · Questions " +
        (assessmentPage * pageSize + 1) +
        "–" +
        Math.min((assessmentPage + 1) * pageSize, l.questions.length);
      form.querySelectorAll("[data-assessment-page]").forEach((button) => {
        if (Number(button.dataset.assessmentPage) === assessmentPage)
          button.setAttribute("aria-current", "page");
        else button.removeAttribute("aria-current");
      });
      form.querySelector("[data-page-back]").disabled = assessmentPage === 0;
      form.querySelector("[data-page-next]").hidden =
        assessmentPage === pages - 1;
      if (submit) {
        submit.hidden = locked || passed;
        submit.textContent = confirmSubmission ? "Confirm" : "Submit";
      }
      const notice = form.querySelector("[data-submit-confirm]");
      notice.hidden = !confirmSubmission;
      if (confirmSubmission) {
        const count = answersNow().filter((answer) => answer !== null).length;
        notice.textContent =
          "You have answered " +
          count +
          " of " +
          l.questions.length +
          " questions. Submit now? " +
          (count < l.questions.length
            ? "Unanswered questions will count as incorrect. "
            : "") +
          "Select Confirm to submit, or continue answering.";
      }
    };
    const movePage = (page) => {
      assessmentPage = page;
      confirmSubmission = false;
      updatePages();
      root.scrollIntoView({ block: "start", behavior: "smooth" });
    };
    if (paged) {
      form
        .querySelectorAll("[data-assessment-page]")
        .forEach(
          (button) =>
            (button.onclick = () =>
              movePage(Number(button.dataset.assessmentPage))),
        );
      form.querySelector("[data-page-back]").onclick = () =>
        movePage(Math.max(0, assessmentPage - 1));
      form.querySelector("[data-page-next]").onclick = () =>
        movePage(Math.min(pages - 1, assessmentPage + 1));
    }
    form.addEventListener("change", () => {
      confirmSubmission = false;
      if (paged && submit) submit.textContent = "Submit";
      fields.forEach((field, n) => {
        selected[n] = field.querySelector("input:checked")?.value ?? null;
      });
      updateSubmit();
      updatePages();
      if (!locked && !passed) {
        progress[l.id] = { ...progress[l.id], draftAnswers: answersNow() };
        try {
          localStorage.setItem(key, JSON.stringify(progress));
        } catch {}
      }
    });
    updateSubmit();
    updatePages();
    root.querySelector("[data-restart-module]").onclick = () => {
      if (progress[l.id]?.passed) return;
      delete progress[l.id];
      delete progress.demoCompleted;
      if (induction) delete progress.finalPassed;
      save();
      openLesson(host, index);
    };
    root.querySelector("form").onsubmit = (e) => {
      e.preventDefault();
      if (paged) {
        if (!answersNow().some((answer) => answer !== null)) return;
        if (!confirmSubmission) {
          confirmSubmission = true;
          updatePages();
          return;
        }
        completeFinal(host, false);
        return;
      }
      if (
        !l.questions.every((q, n) =>
          form.querySelector('input[name="q' + n + '"]:checked'),
        )
      )
        return;
      const previous = progress[l.id] || {};
      if (previous.passed || (previous.attempts || 0) >= 2) return;
      const data = new FormData(e.target),
        answers = l.questions.map((q, n) => Number(data.get("q" + n))),
        score = l.questions.reduce(
          (v, q, n) => v + (answers[n] === q.correct ? 1 : 0),
          0,
        ),
        attempt = Math.min((previous.attempts || 0) + 1, 2),
        passed = score === l.questions.length;
      progress[l.id] = {
        ...previous,
        watched: true,
        passed,
        answers,
        draftAnswers: answers,
        score,
        attempts: attempt,
      };
      if (induction && passed) progress.finalPassed = true;
      if (passed) {
        save();
        const area = host.querySelector(".lh-player"),
          trigger = host.querySelector('[data-lesson="' + index + '"]');
        trigger.after(area);
        trigger.setAttribute("aria-expanded", "true");
        host.dataset.activeLesson = String(index);
        area.innerHTML =
          '<div class="lh-success" role="status"><h3>Assessment complete</h3><p>You achieved ' +
          Math.round((score / l.questions.length) * 100) +
          "% on this assessment.</p></div>";
      } else {
        try {
          localStorage.setItem(key, JSON.stringify(progress));
        } catch {}
        assessment(host, l, index);
      }
    };
    if (l.assessmentOnly && !induction) {
      lockCourseForFinal(host, true);
      startFinalClock(host);
    }
    root.scrollIntoView({ block: "nearest", behavior: "smooth" });
  }
  // Recover completion from final results saved by earlier versions without re-emitting the event.
  if (recordCompletion()) persist();
  function mount(host, options = {}) {
    courseDisabled = !induction && Number(options.allowPsan) === 1;    
    hosts.add(host);
    const finalPending=finalActive()||progress[finalId]?.attempts>0&&!progress[finalId]?.passed;
    const lastModule = lessons.findIndex(
      (lesson) => lesson.id === progress.lastModuleId,
    );
    const firstIncomplete = lessons.findIndex((lesson) => !isDone(lesson));
    const resumeIndex = finalPending
      ? lessons.length - 1
      : lastModule >= 0
        ? Math.min(lastModule, firstIncomplete)
        : firstIncomplete;
    const resume =
      !induction &&
      !courseDisabled &&
      !getCompletion() &&
      resumeIndex >= 0 &&
      (finalPending || lastModule >= 0 || firstIncomplete > 0);
    if (resume) host.dataset.modulesOpen = "true";
    render(host);
    if (resume) openLesson(host, resumeIndex);
  }
  return { mount, lessons, getCompletion };
}
window.PIRBLearning = (() => {
  const review = createPIRBCourse();
  return {
    lessons: review.lessons,
    getCompletion: review.getCompletion,
    mount(host, options = {}) {
      host.innerHTML =
        '<div class="lh-catalog"><div data-review-course></div><div data-artisan-course></div></div>';
      review.mount(host.querySelector("[data-review-course]"), options);
      PIRBArtisan.mount(host.querySelector("[data-artisan-course]"));
    },
  };
})();
