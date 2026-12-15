export type VisitStatus = "NOT_VISITED" | "VISITED";
export type Segment = "B2G" | "B2B";

export interface Entity {
    id: string;
    name: string;
    type: string;
    segment: Segment;
    region: string;
}

export interface Activity {
    id: string;
    entityId: string;
    entity: Entity;
    segment: Segment;
    visitDate: string;
    status: VisitStatus;
    sales: {
        id: number;
        name: string;
    };
}

export interface ActivityFilters {
    search: string;
    segment: string;
    status: string;
    from: string;
    to: string;
}