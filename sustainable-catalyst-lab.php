<?php
/**
 * Plugin Name: Sustainable Catalyst Lab
 * Plugin URI: https://sustainablecatalyst.com/lab/
 * Description: Modular scientific workspace for natural science and engineering feeds, climate maps, chemistry, physics, biology, astronomy, materials, Earth systems, climate, ocean, marine science, energy, universal visualization and export, selectable-text PDF reports, Decision Studio handoff packets, portable method contracts, governed Python Compute Core, scientific model studio, shared scientific visualization, scientific computing, numerical methods, numerical validation and benchmark libraries, precision and solver governance, accessible scientific visualization, checkpointed long-running jobs, result caching, curated multi-language execution, workspace data management, production recovery, incident diagnostics, experiments, evidence, notebooks, scientific workflow orchestration, dependency graphs, declarative workflow conditions, checkpoint history, partial recovery, durable schedules, authenticated event triggers, missed-run recovery, concurrency controls, adaptive experiment campaigns, sequential design, Gaussian-process surrogate modeling, Bayesian optimization, active learning, predictive uncertainty, resource-aware trial search, budget-aware orchestration, closed-loop simulation and instrument campaigns, signed measurement ingestion, safety interlocks, operator-approved setpoints, shared research projects, role-governed team workspaces, single-use invitations, collaboration-safe resource linking, append-only review discussions, review assignments, approval gates, immutable scientific sign-off, immutable workspace version history, named research branches, three-way merge, conflict resolution, protected-branch approval gates, institutional node federation, local-data execution, signed execution envelopes, node attestations, offline field research, sealed work packages, resumable edge synchronization, conflict-safe reconciliation, field-device provenance, reproducibility packages, research publication rendering, citation exports, verification manifests, scientific publication sign-off, typed cross-product research handoffs, stable public research APIs, signed webhooks, expiring research embeds, Python and TypeScript research SDKs, institutional administration, human and service identity records, role bindings, workspace classification, retention governance, approval workflows, policy evaluation, encrypted secrets, replay protection, signed audit chains, privacy workflows, stable instance identity, consistent backups, staged restore, migration journals, cross-instance transfer, disaster-recovery drills, performance budgets, load validation, safe chaos scenarios, capacity evidence, institutional beta cohorts, guided research journeys, end-to-end scientific study lifecycles, human-reviewed stage evidence, scientific claims, explicit evidence matrices, conclusion traceability, scientific literature registries, citation graphs, source-to-claim provenance, systematic evidence synthesis, replication assessment, fixed/random-effects meta-analysis, heterogeneity and sensitivity diagnostics, transparent scientific evidence grading, contradiction analysis, human-reviewed consensus boundaries, competing hypotheses, explicit predictions, discriminating tests, falsifying evidence challenges, human-reviewed scientific argument maps, scientific theory and conceptual-model workspaces, explicit constructs and mechanisms, falsification boundaries, research-question and hypothesis registries, preregistration freeze snapshots, timestamped deviation logs, privacy-minimized product telemetry, feedback and known-limitations operations, support pathways, beta release-readiness gates, and data-connected documentation.
 * Version: 0.163.1.10
 * Update URI: https://sustainablecatalyst.com/lab/
 * Author: Content Catalyst LLC
 * License: GPL-2.0-or-later
 * Text Domain: sustainable-catalyst-lab
 */

if (!defined('ABSPATH')) { exit; }

require_once __DIR__ . '/includes/sc-lab-release-bootstrap.php';
$sc_lab_release_manifest = sc_lab_read_release_manifest(__DIR__);
define('SC_LAB_RELEASE_VERSION', sc_lab_manifest_semver($sc_lab_release_manifest, 'releaseVersion', '0.163.1.10'));
define('SC_LAB_FEATURE_VERSION', sc_lab_manifest_semver($sc_lab_release_manifest, 'featureVersion', SC_LAB_RELEASE_VERSION));
define('SC_LAB_PLATFORM_COMPAT_VERSION', sc_lab_manifest_semver($sc_lab_release_manifest, 'platformVersion', '1.0.0'));
define('SC_LAB_PLATFORM_VERSION', SC_LAB_PLATFORM_COMPAT_VERSION);
// Deprecated compatibility alias. Never use SC_LAB_VERSION as the public Lab release identity.
define('SC_LAB_VERSION', SC_LAB_PLATFORM_COMPAT_VERSION);
unset($sc_lab_release_manifest);
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-architecture-building.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-architecture-building-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-urban-planning-spatial.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-urban-planning-spatial-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-sustainable-cities-resilience.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-sustainable-cities-resilience-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-comparative-economics-development-systems.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-comparative-economics-development-systems-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-aerospace-engineering-flight-systems.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-aerospace-engineering-flight-systems-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-rocket-propulsion-spaceflight.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-rocket-propulsion-spaceflight-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-microbiology-laboratory.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-microbiology-laboratory-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-circular-economy-industrial-ecology.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-circular-economy-industrial-ecology-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-civil-infrastructure-interface-repair.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-engineering-interface-repair-v0200.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-civil-runtime-v0200.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-civil-panel-router-v0200.php';
define('SC_LAB_FILE', __FILE__);
define('SC_LAB_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('SC_LAB_PLUGIN_SLUG', 'sustainable-catalyst-lab');
define('SC_LAB_DIR', plugin_dir_path(__FILE__));
define('SC_LAB_URL', plugin_dir_url(__FILE__));

require_once SC_LAB_DIR . 'includes/class-sc-lab-feeds.php';
require_once SC_LAB_DIR . 'includes/class-sc-lab-rest.php';
require_once SC_LAB_DIR . 'includes/class-sc-lab-admin.php';
require_once SC_LAB_DIR . 'includes/class-sc-lab-plugin.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biochemistry-molecular-analysis.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biochemistry-molecular-analysis-rest.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biochemistry-production-v0211.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biochemistry-batch-rest-v0212.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-molecular-validation-rest-v0213.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biotechnology-bioprocess-rest-v0220.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bioprocess-production-v0221.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bioprocess-monitoring-control-v0222.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bioprocess-monitoring-rest-v0222.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bioprocess-validation-provenance-v0223.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bioprocess-validation-rest-v0223.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biomedical-engineering-biosignals-v0230.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biomedical-biosignals-rest-v0230.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biosignal-production-v0231.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biosignal-visualization-comparison-v0232.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biosignal-visualization-rest-v0232.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genetics-genomics-v0240.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genetics-genomics-rest-v0240.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genomics-production-v0241.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genomic-visualization-v0242.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genomic-visualization-rest-v0242.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genomic-validation-v0243.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-genomic-validation-rest-v0243.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-laboratory-data-instrumentation-v0250.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-laboratory-instrumentation-rest-v0250.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-instrumentation-production-v0251.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-instrumentation-live-visualization-v0252.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-instrumentation-live-rest-v0252.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-instrumentation-validation-custody-v0253.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-instrumentation-validation-rest-v0253.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biotechnology-bioprocess-engineering-v0220.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-molecular-validation-provenance-v0213.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-biochemistry-visualization-batch-v0212.php';

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-runtime-repair-v02631.php';
SC_Lab_Runtime_Repair_V02631::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-integrity-v02632.php';
SC_Lab_Integrity_V02632::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-observe-domain-v02633.php';
// v0.26.3.4 supersedes the v0.26.3.3 feed-panel mount while retaining its climate and compatibility code.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-observe-feeds-v02634.php';
SC_Lab_Observe_Domain_V02633::init();
SC_Lab_Observe_Feeds_V02634::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-functional-validation-v0264.php';
SC_Lab_Functional_Validation_V0264::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-interface-reliability-v0265.php';
SC_Lab_Interface_Reliability_V0265::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-production-stability-v0266.php';
SC_Lab_Production_Stability_V0266::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-numerical-methods-v0270.php';
SC_Lab_Numerical_Methods_V0270::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-numerical-validation-v0271.php';
SC_Lab_Numerical_Validation_V0271::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-long-jobs-v0272.php';
SC_Lab_Long_Jobs_V0272::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-numerical-governance-v0273.php';
SC_Lab_Numerical_Governance_V0273::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-numerical-visualization-v0274.php';
SC_Lab_Numerical_Visualization_V0274::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-project-workspace-v0280.php';
SC_Lab_Project_Workspace_V0280::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-dataset-registry-v0281.php';
SC_Lab_Dataset_Registry_V0281::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-reproducible-runs-v0282.php';
SC_Lab_Reproducible_Runs_V0282::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-provenance-v0290.php';
SC_Lab_Research_Provenance_V0290::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-quality-v0291.php';
SC_Lab_Research_Quality_V0291::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-external-discovery-v0292.php';
SC_Lab_External_Discovery_V0292::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-experiment-framework-v0300.php';
SC_Lab_Experiment_Framework_V0300::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-design-studies-v0301.php';
SC_Lab_Design_Studies_V0301::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-model-calibration-v0302.php';
SC_Lab_Model_Calibration_V0302::init();

// v0.48.0 integrates uncertainty, sensitivity, and probabilistic visualization; v0.47 Graph Studio and the v0.42-v0.46 modeling foundations remain governed foundations.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-model-studio-v0460.php';
SC_Lab_Model_Studio_V0460::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-v0470.php';
SC_Lab_Graph_Studio_V0470::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-visualization-engine-v0730.php';
SC_Lab_Scientific_Visualization_Engine_V0730::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-visualization-engine-v0740.php';
SC_Lab_Scientific_Visualization_Engine_V0740::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-data-binding-v0750.php';
SC_Lab_Scientific_Data_Binding_V0750::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-large-data-visualization-v0760.php';
SC_Lab_Large_Data_Visualization_V0760::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-scene-v0770.php';
SC_Lab_Scientific_Scene_V0770::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-time-parameter-space-v0780.php';
SC_Lab_Time_Parameter_Space_V0780::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-linked-views-v0790.php';
SC_Lab_Linked_Views_V0790::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-spatial-geospatial-raster-v0800.php';
SC_Lab_Spatial_Geospatial_Raster_V0800::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-annotation-measurement-markup-v0810.php';
SC_Lab_Annotation_Measurement_Markup_V0810::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-uncertainty-ensemble-distribution-v0820.php';
SC_Lab_Uncertainty_Ensemble_Distribution_V0820::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-provenance-aware-figures-v0830.php';
SC_Lab_Provenance_Aware_Figures_V0830::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-gpu-renderer-architecture-v0840.php';
SC_Lab_GPU_Renderer_Architecture_V0840::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-webgl2-scientific-renderer-v0850.php';
SC_Lab_WebGL2_Scientific_Renderer_V0850::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-system-dynamics-feedback-v0860.php';
SC_Lab_System_Dynamics_Feedback_V0860::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-webgpu-scientific-renderer-v0870.php';
SC_Lab_WebGPU_Scientific_Renderer_V0870::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-scientific-scene-v0880.php';
SC_Lab_Advanced_Scientific_Scene_V0880::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-probabilistic-analysis-v0480.php';
SC_Lab_Probabilistic_Analysis_V0480::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-presentation-repair-v0481.php';
SC_Lab_Presentation_Repair_V0481::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-presentation-runtime-v0482.php';
SC_Lab_Presentation_Runtime_V0482::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-visualization-front-door-v0710.php';
SC_Lab_Advanced_Visualization_Front_Door_V0710::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-homepage-biodiversity-v0720.php';
SC_Lab_Homepage_Biodiversity_V0720::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-contextual-navigation-v0483.php';
SC_Lab_Contextual_Navigation_V0483::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-shared-model-handoff-v0490.php';
SC_Lab_Shared_Model_Handoff_V0490::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-reproducible-model-package-v0500.php';
SC_Lab_Reproducible_Model_Package_V0500::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-statistical-modeling-v0510.php';
SC_Lab_Advanced_Statistical_Modeling_V0510::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bayesian-inference-v0520.php';
SC_Lab_Bayesian_Inference_V0520::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-correlated-uncertainty-v0530.php';
SC_Lab_Correlated_Uncertainty_V0530::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-dynamic-systems-v0540.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-data-transformations-v0550.php';
SC_Lab_Data_Transformations_V0550::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-experimental-design-v0560.php';
SC_Lab_Advanced_Experimental_Design_V0560::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-workflow-composer-v0570.php';
SC_Lab_Scientific_Workflow_Composer_V0570::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-compute-hardening-v0580.php';
SC_Lab_Scientific_Compute_Hardening_V0580::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-audit-v0590.php';
SC_Lab_Scientific_Audit_V0590::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-integrated-research-beta-v0600.php';
SC_Lab_Integrated_Research_Beta_V0600::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-beta-field-diagnostics-v0601.php';
SC_Lab_Beta_Field_Diagnostics_V0601::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-study-lifecycle-v0610.php';
SC_Lab_Scientific_Study_Lifecycle_V0610::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-claims-v0620.php';
SC_Lab_Scientific_Claims_V0620::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-literature-v0630.php';
SC_Lab_Scientific_Literature_V0630::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-evidence-synthesis-v0640.php';
SC_Lab_Evidence_Synthesis_V0640::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-evidence-grading-v0650.php';
SC_Lab_Evidence_Grading_V0650::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-argumentation-v0660.php';
SC_Lab_Scientific_Argumentation_V0660::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-causal-inference-v0670.php';
SC_Lab_Causal_Inference_V0670::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-hierarchical-modeling-v0680.php';
SC_Lab_Hierarchical_Modeling_V0680::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-theory-v0690.php';
SC_Lab_Scientific_Theory_V0690::init();
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-preregistration-v0700.php';
SC_Lab_Preregistration_V0700::init();
SC_Lab_Dynamic_Systems_V0540::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-distributed-dispatcher-v0310.php';
SC_Lab_Distributed_Dispatcher_V0310::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-persistent-queue-v0311.php';
SC_Lab_Persistent_Queue_V0311::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-worker-agent-v0312.php';
SC_Lab_Worker_Agent_V0312::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-artifact-transport-v0313.php';
SC_Lab_Artifact_Transport_V0313::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-dispatcher-operations-v0314.php';
SC_Lab_Dispatcher_Operations_V0314::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-workflow-orchestration-v0320.php';
SC_Lab_Workflow_Orchestration_V0320::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-workflow-automation-v0322.php';
SC_Lab_Workflow_Automation_V0322::init();

// v0.33.1 Bayesian Optimization, Active Learning, and Resource-Aware Search.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-experiment-campaigns-v0331.php';
SC_Lab_Experiment_Campaigns_V0331::init();

// v0.33.2 Closed-Loop Simulation and Instrument Campaigns.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-closed-loop-campaigns-v0332.php';
SC_Lab_Closed_Loop_Campaigns_V0332::init();

// v0.34.0 Scientific Model Registry and Environment Reproduction.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-model-registry-v0340.php';
SC_Lab_Model_Registry_V0340::init();

// v0.34.1 Ensemble Simulation, Global Sensitivity, and Uncertainty.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-ensemble-uncertainty-v0341.php';
SC_Lab_Ensemble_Uncertainty_V0341::init();

// v0.34.2 Surrogate Models and Reduced-Order Analysis.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-surrogate-reduced-order-v0342.php';
SC_Lab_Surrogate_Reduced_Order_V0342::init();

// v0.35.0 Shared Research Projects and Team Workspaces.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-team-workspaces-v0350.php';
SC_Lab_Team_Workspaces_V0350::init();

// v0.35.1 Review, Comments, Approvals, and Scientific Sign-Off.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-workspace-review-v0351.php';
SC_Lab_Workspace_Review_V0351::init();

// v0.35.2 Version History, Branching, Merge, and Conflict Resolution.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-workspace-versioning-v0352.php';
SC_Lab_Workspace_Versioning_V0352::init();

// v0.36.0 Scientific Artifact Repository and Data Federation.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-artifact-repository-v0360.php';
SC_Lab_Artifact_Repository_V0360::init();

// v0.36.1 Institutional Node Federation and Local-Data Execution.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-institutional-node-federation-v0361.php';
SC_Lab_Institutional_Node_Federation_V0361::init();

// v0.36.2 Offline Field Research and Edge Synchronization.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-offline-edge-sync-v0362.php';
SC_Lab_Offline_Edge_Sync_V0362::init();

// v0.37.0 Reproducibility Packages and Research Publication Studio.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-publication-studio-v0370.php';
// v0.37.1 Manuscript, Report, Notebook, and Methods Assembly.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-manuscript-assembly-v0371.php';
// v0.37.2 Public Reproduction and Verification Portal.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-public-reproduction-v0372.php';
// v0.38.0 Sustainable Catalyst Research Interoperability Layer.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-interoperability-v0380.php';

// v0.38.1 Typed Cross-Product Research Handoffs.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-typed-cross-product-handoffs-v0381.php';
// v0.38.2 Public API, Webhooks, Embeds, and Research SDK.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-public-research-integrations-v0382.php';
// v0.39.0 Institutional Administration, Identity, and Governance.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-institutional-governance-v0390.php';
// v0.39.1 Security, Privacy, Secrets, and Audit Hardening.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-security-privacy-v0391.php';
// v0.39.2 Multi-Instance Operations, Backup, Migration, and Disaster Recovery.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-multi-instance-operations-v0392.php';
// v0.39.3 Performance, Load, and Chaos Validation.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-performance-chaos-v0393.php';
// v0.40.0 Connected Scientific Research Platform Beta.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-connected-platform-beta-v0400.php';
// v0.40.1 Accessibility, Mobile, Offline, and Interface Finalization.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-interface-finalization-v0401.php';
// v0.40.2 Migration, Compatibility, and Public Release Hardening.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-public-release-hardening-v0402.php';
// v1.0.0 Connected Scientific Research and Compute Platform.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-connected-platform-v1000.php';
SC_Lab_Publication_Studio_V0370::init();

require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-python-compute-core-v0261.php';
SC_Lab_Python_Compute_Core_V0261::init();


// v0.89.0 Lab / Carbon & Nature v0.6.0 — Soil Organic Carbon Lab Foundation.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-soil-organic-carbon-v0890.php';
SC_Lab_Soil_Organic_Carbon_V0890::init();

// v0.90.0 Lab / Carbon & Nature v0.7.0 — SOC Sampling & Field Measurement Studio.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-soc-sampling-v0900.php';
SC_Lab_SOC_Sampling_V0900::init();

// v0.91.0 Lab / Carbon & Nature v0.8.0 — SOC Change & Sequestration Model.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-soc-change-v0910.php';
SC_Lab_SOC_Change_V0910::init();

// v0.92.0 Lab / Carbon & Nature v0.9.0 — SOC Spatial Variability & Uncertainty.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-soc-uncertainty-v0920.php';
SC_Lab_SOC_Uncertainty_V0920::init();

// v0.93.0 Lab / Carbon & Nature v0.10.0 — SOC Management Scenario Studio.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-soc-scenarios-v0930.php';
SC_Lab_SOC_Scenarios_V0930::init();

// v0.94.0 Lab / Carbon & Nature v0.11.0 — Whole-Farm GHG Balance.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-whole-farm-ghg-v0940.php';
SC_Lab_Whole_Farm_GHG_V0940::init();

// v0.95.0 Lab / Carbon & Nature v0.12.0 — Carbon MRV Method Registry.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-registry-v0950.php';
SC_Lab_Carbon_MRV_Registry_V0950::init();

// v0.96.0 Lab / Carbon & Nature v0.13.0 — MRV Protocol Builder.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-protocol-v0960.php';
SC_Lab_Carbon_MRV_Protocol_V0960::init();

// v0.97.0 Lab / Carbon & Nature v0.14.0 — Monitoring Plan & Sampling Designer.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-monitoring-v0970.php';
SC_Lab_Carbon_MRV_Monitoring_V0970::init();

// v0.98.0 Lab / Carbon & Nature v0.15.0 — MRV Uncertainty & Detection Engine.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-uncertainty-v0980.php';
SC_Lab_Carbon_MRV_Uncertainty_V0980::init();

// v0.99.0 Lab / Carbon & Nature v0.16.0 — Verification Evidence Ledger.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-verification-ledger-v0990.php';
SC_Lab_Carbon_MRV_Verification_Ledger_V0990::init();

// v0.100.0 Lab / Carbon & Nature v0.17.0 — MRV Reporting & Audit Packets.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-carbon-mrv-reporting-v01000.php';
SC_Lab_Carbon_MRV_Reporting_V01000::init();

// v0.104.0 Lab — Platform Core v3 Runtime Adapter & Capability Registration.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-adapter-v01040.php';
SC_Lab_Platform_Core_V3_Adapter_V01040::init();

// v0.105.0 Lab — Canonical Research Object Mapping.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-object-mapping-v01050.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-research-context-v01060.php';

// v0.107.0 Lab — Scientific Execution Lineage Bridge.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-execution-lineage-v01070.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-findings-validation-v01080.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-visual-scene-v01090.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-scholarly-package-v01100.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-scientific-investigation-v01110.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-integration-certification-v01120.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-platform-core-v3-production-runtime-v01130.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-visualization-design-system-v01140.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-statistical-uncertainty-graphics-v01150.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-interactive-scientific-dashboards-v01160.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-advanced-3d-4d-scientific-visualization-v01170.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-visual-research-narrative-figure-composer-v01180.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-figure-intelligence-automatic-layout-v01190.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-exploratory-data-analysis-studio-v01200.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-statistical-modeling-diagnostics-studio-v01210.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-bayesian-analysis-workbench-v01220.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-simulation-monte-carlo-research-studio-v01230.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-sensitivity-global-uncertainty-analysis-studio-v01240.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-causal-research-studio-v01250.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-spatial-spatiotemporal-research-studio-v01260.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-time-series-laboratory-v01270.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-experimental-design-power-analysis-v01280.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-reproduction-replication-studio-v01290.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-research-project-studio-v01300.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-question-hypothesis-workspace-v01310.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-method-selection-intelligence-v01320.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-statistical-assumption-diagnostic-intelligence-v01330.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-evidence-synthesis-intelligence-ii-v01340.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-competing-model-hypothesis-analysis-v01350.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-visualization-experience-v01351.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-model-architecture-provenance-graphs-v01352.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-multi-view-scientific-analysis-canvas-v01353.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-interactive-scientific-scene-drilldown-v01354.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-scene-linking-comparative-context-v01355.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-reproducible-visual-analysis-sessions-v01356.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-visual-research-narrative-findings-v01357.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-review-critique-revision-v01358.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-canonical-runtime-v013581.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-renderer-replacement-v013582.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-recovery-v013583.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-bootstrap-finalization-v0135831.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-live-binding-v013584.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-provenance-interaction-recovery-v0135841.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-native-provenance-v013585.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-provenance-authority-v0135851.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-incremental-interaction-v0135852.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-context-relationships-v0135853.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-object-explorer-v013590.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-path-analysis-v0135100.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-competing-paths-v0135110.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-threads-v0135120.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-resolution-v0135130.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-audit-v0135140.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-verification-artifacts-v0135150.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-revision-impact-v0135160.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-reproduction-v0135170.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-multi-reviewer-panels-v0135180.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-cross-review-synthesis-v0135190.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-closure-v0135200.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-review-workspace-consolidation-v0135210.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-change-impact-living-analysis-v01370.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-program-intelligence-v01380.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scholarly-study-original-research-package-v01390.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-research-operating-system-v01400.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-machine-learning-experiment-workspace-v01410.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-neural-architecture-training-configuration-v01411.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-training-curves-metrics-checkpoint-visualization-v01412.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-model-comparison-experiment-matrix-v01413.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-hyperparameter-study-search-results-v01414.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-ablation-study-framework-v01415.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-neural-explainability-workspace-v01416.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-embedding-explorer-v01417.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-reproducible-neural-research-package-v01418.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-integrated-neural-research-workspace-v01420.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-computational-linguistics-research-workspace-v01430.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-statistical-econometric-research-workspace-v01440.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-simulation-computational-experiment-workspace-v01450.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-network-science-research-workspace-v01460.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-machine-learning-experiment-workspace-v01470.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-multimodal-scientific-experiment-workspace-v01480.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-model-validation-benchmark-laboratory-v01490.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-integrated-computational-research-laboratory-v01500.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-workflow-experiment-orchestration-v01510.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-cross-workspace-research-dependency-graph-v01520.php';
SC_Lab_Platform_Core_V3_Object_Mapping_V01050::init();


require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-frontend-runtime-v015204.php';
SC_Lab_Frontend_Runtime_V015204::init();

// v0.152.0.5 — production safe boot, legacy enqueue isolation, and patch-aware integrity.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-production-safe-boot-v015205.php';
SC_Lab_Production_Safe_Boot_V015205::init();

// v0.152.0.6 — safe-boot stabilization, late legacy-runtime gate, canonical release presentation, and integrity-notice authority.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-production-safe-boot-v015206.php';
SC_Lab_Production_Safe_Boot_V015206::init();

// v0.152.0.7 — bounded interactive 4D front door and Python Compute Core reconnection.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-interactive-4d-front-door-v015207.php';
SC_Lab_Interactive_4D_Front_Door_V015207::init();

// v0.152.0.9 — compute-backed multidimensional response-surface and parameter explorer.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-response-surface-parameter-explorer-v015209.php';
SC_Lab_Response_Surface_Parameter_Explorer_V015209::init();


// v0.152.0.10 — compute-backed uncertainty, local sensitivity, and bounded seed-replication ensemble explorer.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-uncertainty-sensitivity-ensemble-explorer-v015210.php';
SC_Lab_Uncertainty_Sensitivity_Ensemble_Explorer_V015210::init();

// v0.152.0.11 — linked scientific views, shared cross-view selection, and Graph Studio handoff.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-linked-scientific-views-v015211.php';
SC_Lab_Linked_Scientific_Views_V015211::init();

// v0.152.0.13 — 4D front-door layout and visualization render recovery; v0.152.0.12 persistence/handoff behavior retained.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-front-door-layout-render-recovery-v015213.php';
SC_Lab_Front_Door_Layout_Render_Recovery_V015213::init();

// v0.153.0 — 4D Computational Research Workspace; promotes recovered 4D scenes into project-linked server-backed assets.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-4d-computational-research-workspace-v01530.php';
SC_Lab_4D_Computational_Research_Workspace_V01530::init();

// v0.154.0 — Reproducible Protocol & Computational Notebook Workspace; immutable protocols/notebooks and verified reproduction manifests.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-reproducible-protocol-notebook-v01540.php';
SC_Lab_Reproducible_Protocol_Notebook_V01540::init();

// v0.155.0 — Batch Experiment, Sweep & Ensemble Orchestration; deterministic campaign plans and explicit Workspace execution handoffs.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-batch-experiment-sweep-ensemble-v01550.php';
SC_Lab_Batch_Experiment_Sweep_Ensemble_V01550::init();

// v0.156.0 — Distributed, HPC & Accelerated Research Coordination; capability-aware placement and scheduler-neutral execution planning.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-distributed-hpc-accelerated-coordination-v01560.php';
SC_Lab_Distributed_HPC_Accelerated_Coordination_V01560::init();

// v0.157.0 — Cross-Study Replication & Meta-Experiment Workspace; immutable study/effect lineage and human-reviewed cross-study synthesis.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-cross-study-replication-meta-experiment-v01570.php';
SC_Lab_Cross_Study_Replication_Meta_Experiment_V01570::init();

// v0.157.0.1 — Canonical Release Identity, Front-Door Synchronization & Workspace Authorization Repair.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-canonical-release-front-door-auth-repair-v015701.php';
SC_Lab_Canonical_Release_Front_Door_Auth_Repair_V015701::init();

// v0.158.0 — Scientific Reproduction & Independent Replication Network; governed replication sites, plans, result receipts and human review.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-scientific-reproduction-independent-replication-network-v01580.php';
SC_Lab_Scientific_Reproduction_Independent_Replication_Network_V01580::init();

// v0.159.0 — Integrated Scientific Review, Validation & Publication Gate; human-controlled readiness and publication handoff.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-integrated-scientific-review-validation-publication-gate-v01590.php';
SC_Lab_Integrated_Scientific_Review_Validation_Publication_Gate_V01590::init();

// v0.160.0 — Computational Research Operating System II; unified human-controlled lifecycle coordination and reproducible package composition.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-computational-research-operating-system-ii-v01600.php';
SC_Lab_Computational_Research_Operating_System_II_V01600::init();

// v0.161.0 — Research Program & Portfolio Orchestration; explicit multi-project programs, portfolios, objectives, milestones and human-controlled governance.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-research-program-portfolio-orchestration-v01610.php';
SC_Lab_Research_Program_Portfolio_Orchestration_V01610::init();

// v0.162.0 — Cross-Project Dependency & Research Resource Planning; explicit dependencies, resource requirements, descriptive conflict analysis and human-approved plans.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-cross-project-dependency-resource-planning-v01620.php';
SC_Lab_Cross_Project_Dependency_Resource_Planning_V01620::init();

// v0.163.0 — Institutional Research Governance & Review Federation; explicit institutions, review bodies, federated review relationships, human decisions and sign-off evidence.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-institutional-research-governance-review-federation-v01630.php';
SC_Lab_Institutional_Research_Governance_Review_Federation_V01630::init();

// v0.163.0.1 — Institutional Governance Configuration Namespace & Backend Startup Repair; isolates the v0.163 federation configuration namespace and preserves the legacy institutional-governance subsystem.

// v0.163.1 — Unified Workspace Shell & Progressive Module Navigation; consolidates specialist workspaces into one progressive application shell.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-unified-workspace-shell-v01631.php';
SC_Lab_Unified_Workspace_Shell_V01631::init();

// v0.163.1.1 — Unified Workspace Shell Live-DOM Binding & Page-Length Repair; survives the v0.154 asset gate and binds the actual live module roots.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-unified-workspace-shell-v016311.php';
SC_Lab_Unified_Workspace_Shell_V016311::init();

// v0.163.1.2 — Front-Door Visualization & Scientific Signals Retention Repair.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-unified-workspace-shell-v016312.php';
SC_Lab_Unified_Workspace_Shell_V016312::init();

// v0.163.1.3 — 4D Front-Door Visual Polish & Compact Control Layout.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-4d-front-door-visual-polish-v016313.php';
SC_Lab_4D_Front_Door_Visual_Polish_V016313::init();

// SC-FIG-01 / FIG-02A — Graph Studio Plotly preview (vendored plotly.js 3.3.1); default off.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-plotly-preview-fig02a.php';
SC_Lab_Graph_Studio_Plotly_Preview_FIG02A::init();

// SC-FIG-01 — generic sc.figure-bundle.v1 renderer in Graph Studio; default off. Must init after FIG-02A
// so an enabled FIG-02A preview keeps its own typed config when both are on.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-figure-bundle-renderer.php';
SC_Lab_Graph_Studio_Figure_Bundle_Renderer::init();

// SC-019 — Graph Studio provenance drawn with the shared research graph runtime (vendored, lock-verified); default off.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-graph-studio-shared-network-sc019.php';
SC_Lab_Graph_Studio_Shared_Network_SC019::init();

// SC-FIG-04.1 — refuse an incompatible Research bridge (0.3.x pins Lab 0.163.1.7). Registered before the
// Lab activation hook so a refused activation changes nothing.
require_once plugin_dir_path(__FILE__) . 'includes/class-sc-lab-plugin-compatibility-fig041.php';
SC_Lab_Plugin_Compatibility_FIG041::init(__FILE__);

register_activation_hook(__FILE__, array('SC_Lab_Plugin', 'activate'));
add_action('plugins_loaded', array('SC_Lab_Plugin', 'instance'));
