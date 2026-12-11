export type AgreementCategory = {
  id: number;
  name: string;
  description?: string;
  color?: string;
  agreement_count?: number;
  created_at?: string;
  updated_at?: string;
};

export type Agreement = {
  id: string;
  dbId: number;
  title: string;
  partnerName: string;
  partner_id?: number;
  category_id?: number;
  responsible_user_id?: number;
  type: AgreementType;
  value: number;
  startDate: string;
  endDate: string;
  status: AgreementStatus;
  owner: string;
  responsiblePerson: string;
  reportingRequirements: string;
  filePath: string;
  fileName?: string;
  fileUrl?: string;
  description: string;
  createdAt: string;
  updatedAt: string;
  rawType?: string;
};

export type AgreementType =
  | 'Partnership Agreement (MoU)'
  | 'Sponsorship Agreement'
  | 'In-kind Donation Agreement'
  | 'In cash Donation Agreement'
  | 'Grant Agreement'
  | 'Service Agreement'
  | 'Internship Agreement'
  | 'Recruitment Agreement'
  | 'Scholarship Agreement'
  | 'Training Agreement'
  | 'Consultancy Agreement'
  | 'Collaboration Agreement';

export type AgreementStatus =
  | 'Draft'
  | 'Active'
  | 'Inactive'
  | 'Expired'
  | 'Expiring'
  | 'Renewed'
  | 'Terminated';

export const agreementTypes: AgreementType[] = [
  'Partnership Agreement (MoU)', 'Sponsorship Agreement', 'In-kind Donation Agreement',
  'In cash Donation Agreement', 'Grant Agreement', 'Service Agreement', 'Internship Agreement',
  'Recruitment Agreement', 'Scholarship Agreement', 'Training Agreement', 'Consultancy Agreement',
  'Collaboration Agreement',
];

export const agreementStatuses: AgreementStatus[] = [
  'Draft', 'Active', 'Inactive', 'Expired', 'Expiring', 'Renewed', 'Terminated',
];

